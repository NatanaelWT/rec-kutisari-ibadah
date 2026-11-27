<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CurrentUserContext
{
    public function user(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    public function isLoggedIn(): bool
    {
        $user = $this->user();

        return $user instanceof User && (bool) ($user->is_active ?? true);
    }

    public function username(): string
    {
        return $this->isLoggedIn() ? trim((string) $this->user()?->username) : '';
    }

    public function accessScope(): string
    {
        return $this->isLoggedIn() ? trim((string) ($this->user()?->access_scope ?? 'pelayan')) : '';
    }

    public function canAccessWorship(): bool
    {
        return $this->isLoggedIn() && in_array(strtolower($this->accessScope()), ['pelayan', 'developer', 'worship_only'], true);
    }
}
