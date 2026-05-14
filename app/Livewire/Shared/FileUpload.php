<?php

namespace App\Livewire\Shared;

use Livewire\Component;
use Livewire\WithFileUploads;

class FileUpload extends Component
{
    use WithFileUploads;

    public $file;
    public $uploadedFiles = [];

    public function save()
    {
        $this->validate([
            'file' => 'required|file|max:10240',
        ]);

        $path = $this->file->store('uploads');
        $this->uploadedFiles[] = [
            'name' => $this->file->getClientOriginalName(),
            'path' => $path,
            'size' => $this->file->getSize(),
        ];
        
        $this->dispatch('file-uploaded');
        $this->reset('file');
    }

    public function render()
    {
        return view('livewire.shared.file-upload');
    }
}