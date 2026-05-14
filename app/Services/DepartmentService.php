<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class DepartmentService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\Department::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\Department::find($id); }
    public function create(array $d) { return \App\Models\Department::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\Department::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\Department::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\Department::query();
        if ($companyId) $q->where('company_id', $companyId);
        return ['total' => $q->count()];
    }
}
