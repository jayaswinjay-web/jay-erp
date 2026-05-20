<?php

namespace App\Services;

use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Batch;
use App\Models\Product;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function receive($productId, $warehouseId, $quantity, $unitCost, $referenceType = null, $referenceId = null)
    {
        return DB::transaction(function () use ($productId, $warehouseId, $quantity, $unitCost, $referenceType, $referenceId) {
            $stock = Stock::firstOrCreate(
                ['product_id' => $productId, 'warehouse_id' => $warehouseId],
                ['quantity' => 0, 'average_cost' => $unitCost]
            );
            $stock->quantity += $quantity;
            if ($stock->quantity > 0) {
                $stock->average_cost = (($stock->quantity - $quantity) * $stock->average_cost + $quantity * $unitCost) / $stock->quantity;
            }
            $stock->save();
            StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'type' => 'receive',
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'movement_date' => now(),
            ]);
            if ($referenceType === 'purchase' && $referenceId) {
                Batch::create([
                    'product_id' => $productId,
                    'warehouse_id' => $warehouseId,
                    'quantity' => $quantity,
                    'remaining_quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'expiry_date' => null,
                    'reference_type' => $referenceType,
                    'reference_id' => $referenceId,
                ]);
            }
            return $stock;
        });
    }

    public function issue($productId, $warehouseId, $quantity, $unitCost, $referenceType = null, $referenceId = null)
    {
        return DB::transaction(function () use ($productId, $warehouseId, $quantity, $unitCost, $referenceType, $referenceId) {
            $stock = Stock::where('product_id', $productId)->where('warehouse_id', $warehouseId)->firstOrFail();
            if ($stock->quantity < $quantity) {
                throw new \Exception('Insufficient stock');
            }
            $stock->quantity -= $quantity;
            $stock->save();
            StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity' => -$quantity,
                'unit_cost' => $unitCost,
                'type' => 'issue',
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'movement_date' => now(),
            ]);
            return $stock;
        });
    }

    public function transfer($productId, $sourceWarehouseId, $destinationWarehouseId, $quantity, $notes)
    {
        return DB::transaction(function () use ($productId, $sourceWarehouseId, $destinationWarehouseId, $quantity, $notes) {
            $this->issue($productId, $sourceWarehouseId, $quantity, 0, 'transfer', null);
            $this->receive($productId, $destinationWarehouseId, $quantity, 0, 'transfer', null);
            StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $sourceWarehouseId,
                'quantity' => -$quantity,
                'unit_cost' => 0,
                'type' => 'transfer',
                'reference_type' => 'transfer',
                'reference_id' => null,
                'notes' => $notes,
                'movement_date' => now(),
            ]);
            return true;
        });
    }

    public function adjust($productId, $warehouseId, $newQuantity, $reason)
    {
        return DB::transaction(function () use ($productId, $warehouseId, $newQuantity, $reason) {
            $stock = Stock::firstOrCreate(
                ['product_id' => $productId, 'warehouse_id' => $warehouseId],
                ['quantity' => 0, 'average_cost' => 0]
            );
            $difference = $newQuantity - $stock->quantity;
            $stock->quantity = $newQuantity;
            $stock->save();
            StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity' => $difference,
                'unit_cost' => $stock->average_cost,
                'type' => 'adjustment',
                'notes' => $reason,
                'movement_date' => now(),
            ]);
            return $stock;
        });
    }

    public function getAvailableStock($productId, $warehouseId = null)
    {
        $query = Stock::where('product_id', $productId);
        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }
        return $query->sum('quantity');
    }

    public function getValuation($companyId, $warehouseId = null)
    {
        $company = Company::findOrFail($companyId);
        $costMethod = $company->cost_method ?? 'weighted_average';
        if ($costMethod === 'fifo' || $costMethod === 'lifo') {
            $query = Batch::whereHas('product', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->where('remaining_quantity', '>', 0);
            if ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            }
            $batches = $query->orderBy('created_at', $costMethod === 'fifo' ? 'asc' : 'desc')->get();
            $total = 0;
            foreach ($batches as $batch) {
                $total += $batch->remaining_quantity * $batch->unit_cost;
            }
            return $total;
        } else {
            $query = Stock::whereHas('product', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
            if ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            }
            $stocks = $query->get();
            $total = 0;
            foreach ($stocks as $stock) {
                $total += $stock->quantity * $stock->average_cost;
            }
            return $total;
        }
    }

    public function getLowStockAlerts($companyId)
    {
        $products = Product::where('company_id', $companyId)->where('reorder_level', '>', 0)->get();
        $alerts = [];
        foreach ($products as $product) {
            $available = $this->getAvailableStock($product->id);
            if ($available < $product->reorder_level) {
                $alerts[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'available' => $available,
                    'reorder_level' => $product->reorder_level,
                ];
            }
        }
        return $alerts;
    }

    public function deductForInvoice(array $items)
    {
        return DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                $productId = $item['product_id'];
                $warehouseId = $item['warehouse_id'] ?? null;
                $quantity = $item['quantity'];
                $batches = Batch::where('product_id', $productId)
                    ->where('remaining_quantity', '>', 0)
                    ->orderBy('created_at', 'asc')
                    ->get();
                $remainingToDeduct = $quantity;
                foreach ($batches as $batch) {
                    if ($remainingToDeduct <= 0) break;
                    $deductFromBatch = min($batch->remaining_quantity, $remainingToDeduct);
                    $batch->remaining_quantity -= $deductFromBatch;
                    $batch->save();
                    $remainingToDeduct -= $deductFromBatch;
                }
                if ($remainingToDeduct > 0) {
                    throw new \Exception("Insufficient batch stock for product {$productId}");
                }
                $this->issue($productId, $warehouseId, $quantity, 0, 'invoice', $item['invoice_id'] ?? null);
            }
            return true;
        });
    }

    public function getStockAging($companyId)
    {
        $batches = Batch::whereHas('product', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->where('remaining_quantity', '>', 0)->get();
        $today = now();
        $aging = [];
        foreach ($batches as $batch) {
            $ageDays = $today->diffInDays($batch->created_at);
            $bucket = '0-30';
            if ($ageDays > 30 && $ageDays <= 60) $bucket = '31-60';
            elseif ($ageDays > 60 && $ageDays <= 90) $bucket = '61-90';
            elseif ($ageDays > 90) $bucket = '90+';
            $productId = $batch->product_id;
            if (!isset($aging[$productId])) {
                $aging[$productId] = [
                    'product_name' => $batch->product->name,
                    '0-30' => 0,
                    '31-60' => 0,
                    '61-90' => 0,
                    '90+' => 0,
                    'total' => 0,
                ];
            }
            $aging[$productId][$bucket] += $batch->remaining_quantity * $batch->unit_cost;
            $aging[$productId]['total'] += $batch->remaining_quantity * $batch->unit_cost;
        }
        return array_values($aging);
    }
}
