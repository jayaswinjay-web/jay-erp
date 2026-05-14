<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CreditNote;

class CreditNotesTable extends Component
{
    use WithPagination;

    public $search = '', $statusFilter = '', $showForm = false, $editId = null;
    public $creditNoteNumber, $customerId, $invoiceId, $amount, $reason, $creditDate, $status = 'draft';
    public $error;

    protected function rules()
    {
        return [
            'creditNoteNumber' => 'required|string|max:50',
            'customerId' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'creditDate' => 'required|date',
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
        $this->creditDate = now()->format('Y-m-d');
    }

    public function openEdit($id)
    {
        $cn = CreditNote::findOrFail($id);
        $this->editId = $id;
        $this->creditNoteNumber = $cn->credit_note_number;
        $this->customerId = $cn->customer_id;
        $this->invoiceId = $cn->invoice_id;
        $this->amount = $cn->amount;
        $this->reason = $cn->reason;
        $this->creditDate = $cn->credit_date?->format('Y-m-d');
        $this->status = $cn->status ?? 'draft';
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->creditNoteNumber = null;
        $this->customerId = null;
        $this->invoiceId = null;
        $this->amount = null;
        $this->reason = null;
        $this->creditDate = now()->format('Y-m-d');
        $this->status = 'draft';
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'credit_note_number' => $this->creditNoteNumber,
                'customer_id' => $this->customerId,
                'invoice_id' => $this->invoiceId,
                'amount' => $this->amount,
                'reason' => $this->reason,
                'credit_date' => $this->creditDate,
                'status' => $this->status,
            ];
            if ($this->editId) {
                CreditNote::where('id', $this->editId)->update($data);
            } else {
                CreditNote::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::ulid(),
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
        CreditNote::findOrFail($id)->delete();
    }

    public function render()
    {
        $query = CreditNote::with(['customer', 'invoice']);
        $companyId = session('active_company_id');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($this->search) {
            $query->where('credit_note_number', 'like', '%' . $this->search . '%');
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $creditNotes = $query->latest('credit_date')->paginate(20);
        return view('livewire.sales.credit-notes-table', compact('creditNotes'));
    }
}
