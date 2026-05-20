<?php

namespace App\Livewire\Manufacturing;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\BillOfMaterial;

class BillOfMaterialsTable extends Component
{
    use WithPagination;
    public $search = '', $statusFilter = '', $showForm = false, $editId = null;
    public $name, $productId, $version = '1.0', $status = 'draft', $notes;
    public $error;

    protected function rules() { return ['name' => 'required|string|max:255', 'productId' => 'required|exists:products,id', 'version' => 'nullable|string|max:20']; }

    public function updatingSearch() { $this->resetPage(); }
    public function openCreate() { $this->resetForm(); $this->showForm = true; }
    public function openEdit($id) {
        $bom = BillOfMaterial::findOrFail($id);
        $this->editId = $id; $this->name = $bom->name;
        $this->productId = $bom->product_id; $this->version = $bom->version;
        $this->status = $bom->status;
        $this->notes = $bom->notes; $this->showForm = true;
    }
    public function resetForm() { $this->editId = null; $this->name = null; $this->productId = null; $this->version = '1.0'; $this->status = 'draft'; $this->notes = null; $this->error = null; $this->showForm = false; $this->resetValidation(); }
    public function save() {
        $this->validate();
        try {
            if ($this->editId) { BillOfMaterial::where('id', $this->editId)->where('company_id', session('active_company_id'))->update(['name'=>$this->name,'product_id'=>$this->productId,'version'=>$this->version,'status'=>$this->status,'notes'=>$this->notes,'updated_by'=>auth()->id()]); }
            else { BillOfMaterial::create(['id'=>(string)\Illuminate\Support\Str::ulid(),'company_id'=>session('active_company_id'),'name'=>$this->name,'product_id'=>$this->productId,'version'=>$this->version,'status'=>$this->status,'notes'=>$this->notes,'created_by'=>auth()->id()]); }
            $this->resetForm();
        } catch (\Exception $e) { $this->error = $e->getMessage(); }
    }
    public function toggleStatus($id) { $bom = BillOfMaterial::where('id', $id)->where('company_id', session('active_company_id'))->firstOrFail(); $bom->status = $bom->status === 'active' ? 'draft' : 'active'; $bom->save(); }
    public function delete($id) { BillOfMaterial::where('id', $id)->where('company_id', session('active_company_id'))->firstOrFail()->delete(); }

    public function render() {
        $query = BillOfMaterial::where('company_id', session('active_company_id'));
        if ($this->search) $query->where(function($q) { $q->where('name','like','%'.$this->search.'%'); });
        if ($this->statusFilter !== '') $query->where('status', $this->statusFilter);
        $boms = $query->latest()->paginate(20);
        $products = \App\Models\Product::where('company_id', session('active_company_id'))->get();
        return view('livewire.manufacturing.bill-of-materials-table', compact('boms', 'products'));
    }
}
