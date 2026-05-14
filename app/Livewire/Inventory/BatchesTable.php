<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Batch;

class BatchesTable extends Component
{
    use WithPagination;

    public $search = '', $productFilter = '', $showForm = false, $editId = null;
    public $batchNumber, $productId, $quantity, $manufactureDate, $expiryDate, $notes;
    public $error;

    protected function rules()
    {
        return [
            'batchNumber' => 'required|string|max:100|unique:batches,batch_number',
            'productId' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $b = Batch::findOrFail($id);
        $this->editId = $id;
        $this->batchNumber = $b->batch_number;
        $this->productId = $b->product_id;
        $this->quantity = $b->quantity;
        $this->manufactureDate = $b->manufacture_date?->format('Y-m-d');
        $this->expiryDate = $b->expiry_date?->format('Y-m-d');
        $this->notes = $b->notes;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->batchNumber = null;
        $this->productId = null;
        $this->quantity = null;
        $this->manufactureDate = null;
        $this->expiryDate = null;
        $this->notes = null;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'batch_number' => $this->batchNumber,
                'product_id' => $this->productId,
                'quantity' => $this->quantity,
                'manufacture_date' => $this->manufactureDate,
                'expiry_date' => $this->expiryDate,
                'notes' => $this->notes,
            ];
            if ($this->editId) {
                Batch::where('id', $this->editId)->update($data);
            } else {
                Batch::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::uuid(),
                    'company_id' => session('active_company_id'),
                ]));
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function delete($id)
    {
        Batch::findOrFail($id)->delete();
    }

    public function render()
    {
        $query = Batch::with('product');
        if ($this->search) {
            $query->where('batch_number', 'like', '%' . $this->search . '%');
        }
        if ($this->productFilter) {
            $query->where('product_id', $this->productFilter);
        }
        $batches = $query->latest()->paginate(20);
        return view('livewire.inventory.batches-table', compact('batches'));
    }
}
