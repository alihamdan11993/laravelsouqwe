<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحديد إمكانية دخول المستخدم إلى لوحة Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // نتأكد إن اللوحة هي admin
        if ($panel->getId() !== 'admin') {
            return false;
        }

        // إعطاء الدخول لو المستخدم عنده الدور super_admin أو عنده إذن access_admin_panel
        return $this->hasRole('super_admin') || $this->can('access_admin_panel');
    }
}
