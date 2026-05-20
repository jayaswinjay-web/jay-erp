<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class QuoteService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = \App\Models\Quote::query();
        if (auth()->check() && auth()->user()->company_id) $q->where('company_id', auth()->user()->company_id);
        return $q->paginate(20);
    }

    public function find(string $id) { return \App\Models\Quote::find($id); }
    public function create(array $d) { return \App\Models\Quote::create($d); }
    public function update(string $id, array $d) { $r = \App\Models\Quote::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return \App\Models\Quote::destroy($id); }
    public function getStats(): array {
        $companyId = auth()->check() ? auth()->user()->company_id : null;
        $q = \App\Models\Quote::query();
        if ($companyId) $q->where('company_id', $companyId);
        $total = $q->count();
        $byStatus = $q->select(\Illuminate\Support\Facades\DB::raw('status, count(*) as count'))
            ->groupBy('status')->pluck('count', 'status')->toArray();
        return ['total' => $total, 'by_status' => $byStatus];
    }
}
