<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class JobPositionService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\JobPosition::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\JobPosition::find($id); }
    public function create(array $d) { return \App\Models\JobPosition::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\JobPosition::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\JobPosition::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\JobPosition::query();
        if ($companyId) $q->where('company_id', $companyId);
        return ['total' => $q->count()];
    }
}
