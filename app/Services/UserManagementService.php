<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserManagementService
{
    public function list(array $f = []): LengthAwarePaginator {
        $q = User::query();
        if (auth()->check() && auth()->user()->company_id) {
            $q->whereHas('companies', fn($q) => $q->where('companies.id', auth()->user()->company_id));
        }
        return $q->paginate(20);
    }

    public function find(string $id) { return User::find($id); }
    public function create(array $d) { return User::create($d); }
    public function update(string $id, array $d) { $r = User::findOrFail($id); $r->update($d); return $r; }
    public function delete(string $id) { return User::destroy($id); }
    public function getStats(): array {
        return ['total_users' => User::count()];
    }
}
