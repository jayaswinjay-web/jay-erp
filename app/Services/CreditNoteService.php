<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class CreditNoteService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\CreditNote::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\CreditNote::find($id); }
    public function create(array $d) { return \App\Models\CreditNote::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\CreditNote::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\CreditNote::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\CreditNote::query();
        if ($companyId) $q->where('company_id', $companyId);
        $total = $q->count();
        $byStatus = $q->select(\Illuminate\Support\Facades\DB::raw('status, count(*) as count'))
            ->groupBy('status')->pluck('count', 'status')->toArray();
        return ['total' => $total, 'by_status' => $byStatus];
    }
}
