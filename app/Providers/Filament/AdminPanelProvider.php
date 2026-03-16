<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\StatsWidget;
use App\Filament\Widgets\UnreadContactsAlert;
use App\Filament\Widgets\UserStatusWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName('GI Energy')
            ->brandLogo(asset('images/logo-gienergy.svg'))
            ->darkModeBrandLogo(asset('images/logo-gienergy-light.svg'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('images/favicon.svg'))
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                UnreadContactsAlert::class, // Alerte contacts non lus (s'affiche en premier si des contacts non lus)
                AccountWidget::class,
                StatsWidget::class,
                UserStatusWidget::class, // Statut de l'utilisateur connecté (en bas)
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->font('Inter')
            ->spa()
            ->renderHook(
                'panels::styles.before',
                fn (): string => '<link rel="stylesheet" href="' . asset('css/admin-custom.css') . '">',
            )
            ->renderHook(
                'panels::body.end',
                fn (): string => '<script>
                    // Désactive la validation HTML5 immédiatement et en continu
                    (function() {
                        function disableHtml5Validation() {
                            document.querySelectorAll("form").forEach(form => {
                                form.setAttribute("novalidate", "novalidate");
                            });
                            document.querySelectorAll("input[required], select[required], textarea[required]").forEach(field => {
                                field.removeAttribute("required");
                            });
                        }
                        
                        // Exécute immédiatement
                        disableHtml5Validation();
                        
                        // Exécute après le chargement du DOM
                        document.addEventListener("DOMContentLoaded", disableHtml5Validation);
                        
                        // Observe les changements dans le DOM (pour les éléments chargés dynamiquement par Livewire)
                        const observer = new MutationObserver(disableHtml5Validation);
                        observer.observe(document.body, { childList: true, subtree: true });
                        
                        // Intercepte tous les événements submit
                        document.addEventListener("submit", function(e) {
                            disableHtml5Validation();
                        }, true);
                        
                        console.log("✓ Validation HTML5 complètement désactivée");
                    })();
                </script>',
            );
    }
}
