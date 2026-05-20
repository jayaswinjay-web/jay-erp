<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class BillOfMaterialService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\BillOfMaterial::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\BillOfMaterial::find($id); }
    public function create(array $d) { return \App\Models\BillOfMaterial::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\BillOfMaterial::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\BillOfMaterial::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\BillOfMaterial::query();
        if ($companyId) $q->where('company_id', $companyId);
        return ['total' => $q->count()];
    }
}
