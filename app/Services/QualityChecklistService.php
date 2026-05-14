<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class QualityChecklistService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\QualityChecklist::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\QualityChecklist::find($id); }
    public function create(array $d) { return \App\Models\QualityChecklist::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\QualityChecklist::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\QualityChecklist::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\QualityChecklist::query();
        if ($companyId) $q->where('company_id', $companyId);
        return ['total' => $q->count()];
    }
}
