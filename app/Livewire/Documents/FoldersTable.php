<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DocumentFolder;

class FoldersTable extends Component
{
    use WithPagination;

    public $search = '', $showForm = false, $editId = null;
    public $name, $parentId = null;
    public $error;

    protected function rules() { return ['name' => 'required|string|max:255']; }
    public function updatingSearch() { $this->resetPage(); }
    public function openCreate() { $this->resetForm(); $this->showForm = true; }
    public function openEdit($id) {
        $f = DocumentFolder::findOrFail($id);
        $this->editId = $id; $this->name = $f->name; $this->parentId = $f->parent_id;
        $this->showForm = true;
    }
    public function resetForm() { $this->editId = null; $this->name = null; $this->parentId = null; $this->error = null; $this->showForm = false; $this->resetValidation(); }
    public function save() {
        $this->validate();
        try {
            $data = ['name'=>$this->name, 'parent_id'=>$this->parentId];
            if ($this->editId) DocumentFolder::where('id',$this->editId)->update($data);
            else DocumentFolder::create(array_merge($data, ['id'=>(string)\Illuminate\Support\Str::uuid(), 'company_id'=>session('active_company_id'), 'created_by'=>auth()->id()]));
            $this->resetForm();
        } catch (\Exception $e) { $this->error = $e->getMessage(); }
    }
    public function delete($id) { DocumentFolder::findOrFail($id)->delete(); }
    public function render() {
        $query = DocumentFolder::with('children');
        if ($this->search) $query->where('name','like','%'.$this->search.'%');
        $folders = $query->whereNull('parent_id')->latest()->paginate(20);
        return view('livewire.documents.folders-table', compact('folders'));
    }
}
