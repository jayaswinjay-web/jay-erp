<?php
namespace App\Livewire\Sales;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Customer;
class PaymentsTable extends Component
{
    use WithPagination;
    public $search = '';
    public $statusFilter = '';
    public $perPage = 20;
    public $showForm = false;
    public $editId = null;
    public $invoiceId, $customerId, $amount, $paymentMethod, $paymentDate, $referenceNumber, $notes;
    public $deleteId = null;
    public $showDeleteConfirm = false;
    public $error;

    protected function rules()
    {
        return [
            'invoiceId' => 'nullable|exists:invoices,id',
            'customerId' => 'nullable|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'paymentMethod' => 'required|string',
            'paymentDate' => 'required|date',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->paymentDate = now()->format('Y-m-d');
    }

    public function openEdit($id)
    {
        $p = Payment::findOrFail($id);
        $this->editId = $id;
        $this->invoiceId = $p->invoice_id;
        $this->customerId = $p->customer_id;
        $this->amount = $p->amount;
        $this->paymentMethod = $p->payment_method;
        $this->paymentDate = $p->payment_date?->format('Y-m-d');
        $this->referenceNumber = $p->reference_number;
        $this->notes = $p->notes;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->invoiceId = null;
        $this->customerId = null;
        $this->amount = null;
        $this->paymentMethod = null;
        $this->paymentDate = now()->format('Y-m-d');
        $this->referenceNumber = null;
        $this->notes = null;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            Payment::findOrFail($this->deleteId)->delete();
            $this->showDeleteConfirm = false;
            $this->deleteId = null;
        }
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'invoice_id' => $this->invoiceId,
                'customer_id' => $this->customerId,
                'amount' => $this->amount,
                'payment_method' => $this->paymentMethod,
                'payment_date' => $this->paymentDate,
                'reference_number' => $this->referenceNumber,
                'notes' => $this->notes,
            ];
            if ($this->editId) {
                Payment::where('id', $this->editId)->update($data);
            } else {
                Payment::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::uuid(),
                    'company_id' => session('active_company_id'),
                    'payment_number' => 'PAY-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                ]));
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function render()
    {
        $query = Payment::with(['invoice', 'customer']);
        $companyId = session('active_company_id'); if ($companyId) $query->where('company_id', $companyId);
        if ($this->search) $query->where('payment_number', 'like', '%'.$this->search.'%');
        if ($this->statusFilter) $query->where('payment_method', $this->statusFilter);
        $payments = $query->latest('payment_date')->paginate($this->perPage);
        $invoices = Invoice::where('company_id', session('active_company_id'))->get();
        $customers = Customer::where('company_id', session('active_company_id'))->get();
        return view('livewire.sales.payments-table', ['payments' => $payments, 'invoices' => $invoices, 'customers' => $customers]);
    }
}
