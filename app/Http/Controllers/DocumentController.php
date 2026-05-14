<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    use ScopesCompany;

    protected $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $documents = Document::where('company_id', $company->id)->paginate(20);
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        
        return view('documents.create');
    }

    public function store(StoreDocumentRequest $request)
    {
        $company = $this->currentCompany();
        
        $document = $this->documentService->create($company, $request->validated());
        return redirect()->route('documents.index')->with('success', 'Document created successfully');
    }

    public function show(Document $document)
    {
        
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        
        return view('documents.edit', compact('document'));
    }

    public function update(UpdateDocumentRequest $request, Document $document)
    {
        
        $this->documentService->update($document, $request->validated());
        return redirect()->route('documents.index')->with('success', 'Document updated successfully');
    }

    public function destroy(Document $document)
    {
        
        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Document deleted successfully');
    }

    public function preview(Document $document)
    {
        
        return $this->documentService->preview($document);
    }

    public function download(Document $document)
    {
        
        return $this->documentService->download($document);
    }

    public function share(Document $document)
    {
        
        $this->documentService->share($document, request()->all());
        return redirect()->route('documents.show', $document)->with('success', 'Document shared');
    }

    public function uploadVersion(Document $document)
    {
        
        $this->documentService->uploadVersion($document, request()->all());
        return redirect()->route('documents.show', $document)->with('success', 'New version uploaded');
    }
}
