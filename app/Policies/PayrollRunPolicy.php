<?php

namespace App\Policies;

use App\Models\PayrollRun;
use App\Models\User;

class PayrollRunPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view payroll');
    }

    public function view(User $user, PayrollRun $payrollRun): bool
    {
        return $user->can('view payroll');
    }

    public function create(User $user): bool
    {
        return $user->can('create payroll');
    }

    public function process(User $user, PayrollRun $payrollRun): bool
    {
        return $user->can('process payroll');
    }
}
