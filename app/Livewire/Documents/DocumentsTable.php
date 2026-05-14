<?php

namespace App\Livewire\Documents;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Document;

class DocumentsTable extends Component
{
    use WithPagination;

    public $search = '', $folderFilter = '', $showForm = false, $editId = null;
    public $name, $folderId, $fileType, $fileSize, $tags, $description;
    public $error;

    protected function rules() { return ['name' => 'required|string|max:255']; }
    public function updatingSearch() { $this->resetPage(); }
    public function openCreate() { $this->resetForm(); $this->showForm = true; }
    public function openEdit($id) {
        $d = Document::findOrFail($id);
        $this->editId = $id; $this->name = $d->name; $this->folderId = $d->folder_id;
        $this->fileType = $d->file_type; $this->fileSize = $d->file_size; $this->tags = $d->tags;
        $this->description = $d->description; $this->showForm = true;
    }
    public function resetForm() { $this->editId = null; $this->name = null; $this->folderId = null; $this->fileType = null; $this->fileSize = null; $this->tags = null; $this->description = null; $this->error = null; $this->showForm = false; $this->resetValidation(); }
    public function save() {
        $this->validate();
        try {
            $data = ['name'=>$this->name,'folder_id'=>$this->folderId,'file_type'=>$this->fileType ?? 'unknown','file_size'=>$this->fileSize ?? 0,'tags'=>$this->tags,'description'=>$this->description,'file_path'=>''];
            if ($this->editId) Document::where('id',$this->editId)->where('company_id', session('active_company_id'))->update($data);
            else Document::create(array_merge($data, ['id'=>(string)\Illuminate\Support\Str::ulid(),'company_id'=>session('active_company_id'),'uploaded_by'=>auth()->id()]));
            $this->resetForm();
        } catch (\Exception $e) { $this->error = $e->getMessage(); }
    }
    public function delete($id) { Document::where('id', $id)->where('company_id', session('active_company_id'))->firstOrFail()->delete(); }
    public function render() {
        $query = Document::with('folder')->where('company_id', session('active_company_id'));
        if ($this->search) $query->where(function($q) { $q->where('name','like','%'.$this->search.'%')->orWhere('file_type','like','%'.$this->search.'%'); });
        if ($this->folderFilter) $query->where('folder_id', $this->folderFilter);
        $documents = $query->latest()->paginate(20);
        return view('livewire.documents.documents-table', compact('documents'));
    }
}
