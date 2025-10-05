<?php

namespace App\Providers\Filament;

use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default() // تحديد هذا البانل كافتراضي
            ->id('admin')
            ->path('admin')
            ->brandName('Souqwe Admin')
            ->login()
            ->authGuard('web')

            // 🎨 تفعيل الـ Material Dashboard Theme
            ->theme(asset('css/filament/admin/theme.css'))

            // 🎨 ألوان Material
            ->colors([
                'primary'   => Color::Blue,
                'secondary' => Color::Purple,
                'success'   => Color::Green,
                'warning'   => Color::Amber,
                'danger'    => Color::Rose,
            ])

            // 📦 اكتشاف الموارد والصفحات والودجتس تلقائيًا
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            // 🔒 إضافة الإضافات
            ->plugins([
                FilamentShieldPlugin::make(),
            ])

            // 🧱 الميدل وير الافتراضية للوحة
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
            ])

            // 🧠 مصادقة Filament
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
