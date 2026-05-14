<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ChartOfAccount;

class ChartOfAccounts extends Component
{
    use WithPagination;

    public $search = '';
    public $typeFilter = '';
    public $showForm = false;
    public $editId = null;
    public $code, $name, $type, $description, $parentAccountId, $isSystem = false;
    public $error;

    protected function rules()
    {
        return [
            'code' => 'required|string|max:20|unique:chart_of_accounts,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'description' => 'nullable|string',
            'parentAccountId' => 'nullable|exists:chart_of_accounts,id',
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $account = ChartOfAccount::where('company_id', session('active_company_id'))->findOrFail($id);
        $this->editId = $id;
        $this->code = $account->code;
        $this->name = $account->name;
        $this->type = $account->type;
        $this->description = $account->description;
        $this->parentAccountId = $account->parent_account_id;
        $this->isSystem = $account->is_system;
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->code = null;
        $this->name = null;
        $this->type = null;
        $this->description = null;
        $this->parentAccountId = null;
        $this->isSystem = false;
        $this->error = null;
        $this->showForm = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();
        try {
            $data = [
                'company_id' => session('active_company_id'),
                'code' => $this->code,
                'name' => $this->name,
                'type' => $this->type,
                'description' => $this->description,
                'parent_account_id' => $this->parentAccountId,
                'is_system' => $this->isSystem,
            ];
            if ($this->editId) {
                ChartOfAccount::where('id', $this->editId)->update($data);
            } else {
                ChartOfAccount::create(array_merge($data, [
                    'id' => (string)\Illuminate\Support\Str::ulid(),
                ]));
            }
            $this->resetForm();
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        }
    }

    public function delete($id)
    {
        ChartOfAccount::where('company_id', session('active_company_id'))->findOrFail($id)->delete();
    }

    public function render()
    {
        $query = ChartOfAccount::where('company_id', session('active_company_id'));

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('code', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        $accounts = $query->orderBy('code')->paginate(50);

        $totalsByType = ChartOfAccount::where('company_id', session('active_company_id'))
            ->selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        return view('livewire.finance.chart-of-accounts', [
            'accounts' => $accounts,
            'totalsByType' => $totalsByType,
        ]);
    }
}
