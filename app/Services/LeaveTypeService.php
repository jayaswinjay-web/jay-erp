<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class LeaveTypeService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\LeaveType::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\LeaveType::find($id); }
    public function create(array $d) { return \App\Models\LeaveType::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\LeaveType::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\LeaveType::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\LeaveType::query();
        if ($companyId) $q->where('company_id', $companyId);
        return ['total' => $q->count()];
    }
}
