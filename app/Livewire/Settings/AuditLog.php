<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class AuditLog extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $logType = '';
    public $userId = '';
    public $dateFrom = '';
    public $dateTo = '';

    public function resetFilters()
    {
        $this->reset(['search', 'logType', 'userId', 'dateFrom', 'dateTo']);
    }

    public function render()
    {
        $companyId = session('active_company_id');
        $query = Activity::with('causer')
            ->where('company_id', $companyId);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('description', 'like', '%'.$this->search.'%')
                  ->orWhereHas('causer', fn($q) => $q->where('name', 'like', '%'.$this->search.'%'));
            });
        }

        if ($this->logType) {
            $query->where('log_name', $this->logType);
        }

        if ($this->userId) {
            $query->where('causer_id', $this->userId);
        }

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $logs = $query->latest()->paginate($this->perPage);

        $logTypes = Activity::where('company_id', session('active_company_id'))
            ->select('log_name')
            ->distinct()
            ->pluck('log_name');

        return view('livewire.settings.audit-log', [
            'logs' => $logs,
            'logTypes' => $logTypes,
        ]);
    }
}
