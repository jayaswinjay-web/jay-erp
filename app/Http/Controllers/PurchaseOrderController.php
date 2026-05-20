<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\PurchaseOrder\StorePurchaseOrderRequest;
use App\Http\Requests\PurchaseOrder\UpdatePurchaseOrderRequest;
use App\Models\PurchaseOrder;
use App\Services\PurchaseOrderService;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    use ScopesCompany;

    protected $purchaseOrderService;

    public function __construct(PurchaseOrderService $purchaseOrderService)
    {
        $this->purchaseOrderService = $purchaseOrderService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $purchaseOrders = PurchaseOrder::where('company_id', $company->id)->paginate(20);
        return view('purchase/purchase-orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        
        return view('purchase/purchase-orders.create');
    }

    public function store(StorePurchaseOrderRequest $request)
    {
        $company = $this->currentCompany();
        
        $purchaseOrder = $this->purchaseOrderService->create($company, $request->validated());
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order created successfully');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        
        return view('purchase/purchase-orders.show', compact('purchaseOrder'));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        
        return view('purchase/purchase-orders.edit', compact('purchaseOrder'));
    }

    public function update(UpdatePurchaseOrderRequest $request, PurchaseOrder $purchaseOrder)
    {
        
        $this->purchaseOrderService->update($purchaseOrder, $request->validated());
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order updated successfully');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        
        $purchaseOrder->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order deleted successfully');
    }

    public function convertToGoodsReceipt(PurchaseOrder $purchaseOrder)
    {
        
        $goodsReceipt = $this->purchaseOrderService->convertToGoodsReceipt($purchaseOrder);
        return redirect()->route('goods-receipts.show', $goodsReceipt)->with('success', 'Converted to goods receipt');
    }

    public function receiveGoods(PurchaseOrder $purchaseOrder)
    {
        
        $this->purchaseOrderService->receiveGoods($purchaseOrder, request()->all());
        return redirect()->route('purchase-orders.show', $purchaseOrder)->with('success', 'Goods received');
    }
}
