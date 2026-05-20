<?php

namespace App\Livewire\Manufacturing;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\WorkOrder;
use App\Models\BillOfMaterial;
use App\Models\SalesOrder;

class WorkOrdersTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $bomId = '';
    public $salesOrderId = '';
    public $workOrderNumber = '';
    public $startDate = '';
    public $endDate = '';
    public $status = 'draft';
    public $quantityPlanned = 0;
    public $quantityProduced = 0;
    public $quantityRejected = 0;
    public $notes = '';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'bomId' => 'required|exists:bills_of_materials,id',
            'salesOrderId' => 'nullable|exists:sales_orders,id',
            'workOrderNumber' => 'required|string|max:100',
            'startDate' => 'required|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
            'status' => 'required|in:draft,in_production,quality_check,completed,cancelled',
            'quantityPlanned' => 'required|numeric|min:0',
            'quantityProduced' => 'nullable|numeric|min:0',
            'quantityRejected' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->workOrderNumber = 'WO-' . strtoupper(substr(uniqid(), -6));
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $workOrder = WorkOrder::find($id);
        if ($workOrder) {
            $this->editId = $workOrder->id;
            $this->bomId = $workOrder->bom_id ?? '';
            $this->salesOrderId = $workOrder->sales_order_id ?? '';
            $this->workOrderNumber = $workOrder->work_order_number ?? '';
            $this->startDate = $workOrder->start_date ? $workOrder->start_date->format('Y-m-d') : '';
            $this->endDate = $workOrder->end_date ? $workOrder->end_date->format('Y-m-d') : '';
            $this->status = $workOrder->status ?? 'draft';
            $this->quantityPlanned = $workOrder->quantity_planned ?? 0;
            $this->quantityProduced = $workOrder->quantity_produced ?? 0;
            $this->quantityRejected = $workOrder->quantity_rejected ?? 0;
            $this->notes = $workOrder->notes ?? '';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'bom_id' => $this->bomId,
            'sales_order_id' => $this->salesOrderId ?: null,
            'work_order_number' => $this->workOrderNumber,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate ?: null,
            'status' => $this->status,
            'quantity_planned' => $this->quantityPlanned,
            'quantity_produced' => $this->quantityProduced,
            'quantity_rejected' => $this->quantityRejected,
            'notes' => $this->notes,
        ];
        if ($this->editId) {
            WorkOrder::find($this->editId)->update($data);
            session()->flash('success', 'Work Order updated successfully');
        } else {
            WorkOrder::create($data);
            session()->flash('success', 'Work Order created successfully');
        }
        $this->resetForm();
        $this->showForm = false;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            WorkOrder::find($this->deleteId)->delete();
            session()->flash('success', 'Work Order deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->bomId = '';
        $this->salesOrderId = '';
        $this->workOrderNumber = '';
        $this->startDate = '';
        $this->endDate = '';
        $this->status = 'draft';
        $this->quantityPlanned = 0;
        $this->quantityProduced = 0;
        $this->quantityRejected = 0;
        $this->notes = '';
        $this->showForm = false;
    }

    public function render()
    {
        $query = WorkOrder::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('work_order_number', 'like', '%'.$this->search.'%')
                  ->orWhere('notes', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $workOrders = $query->with(['bom.product'])->latest()->paginate(20);
        $boms = BillOfMaterial::where('company_id', session('active_company_id') ?? '')->get();
        $salesOrders = SalesOrder::where('company_id', session('active_company_id') ?? '')->get();
        return view('livewire.manufacturing.work-orders-table', ['workOrders' => $workOrders, 'boms' => $boms, 'salesOrders' => $salesOrders]);
    }
}
