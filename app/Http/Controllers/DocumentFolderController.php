<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\DocumentFolder\StoreDocumentFolderRequest;
use App\Http\Requests\DocumentFolder\UpdateDocumentFolderRequest;
use App\Models\DocumentFolder;
use App\Services\DocumentFolderService;
use Illuminate\Http\Request;

class DocumentFolderController extends Controller
{
    use ScopesCompany;

    protected $documentFolderService;

    public function __construct(DocumentFolderService $documentFolderService)
    {
        $this->documentFolderService = $documentFolderService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $folders = DocumentFolder::where('company_id', $company->id)->paginate(20);
        return view('documents.folders', compact('folders'));
    }

    public function create()
    {
        
        return view('document-folders.create');
    }

    public function store(StoreDocumentFolderRequest $request)
    {
        $company = $this->currentCompany();
        
        $folder = $this->documentFolderService->create($company, $request->validated());
        return redirect()->route('document-folders.index')->with('success', 'Folder created successfully');
    }

    public function show(DocumentFolder $documentFolder)
    {
        
        return view('document-folders.show', compact('documentFolder'));
    }

    public function edit(DocumentFolder $documentFolder)
    {
        
        return view('document-folders.edit', compact('documentFolder'));
    }

    public function update(UpdateDocumentFolderRequest $request, DocumentFolder $documentFolder)
    {
        
        $this->documentFolderService->update($documentFolder, $request->validated());
        return redirect()->route('document-folders.index')->with('success', 'Folder updated successfully');
    }

    public function destroy(DocumentFolder $documentFolder)
    {
        
        $documentFolder->delete();
        return redirect()->route('document-folders.index')->with('success', 'Folder deleted successfully');
    }
}
