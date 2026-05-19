<?php

namespace App\Http\Controllers\Auth;

use App\Models\Role;
use Illuminate\Contracts\Auth\Authenticatable;

trait RedirectsToDashboard
{
    protected function dashboardRouteFor(Authenticatable $user): string
    {
        return match ($user?->role?->nama_role) {
            'admin' => route('admin.dashboard'),
            'user' => route('user.dashboard'),
            default => route('home'),
        };
    }

    protected function defaultUserRoleId(): ?int
    {
        return Role::where('nama_role', 'user')->value('id');
    }
}
