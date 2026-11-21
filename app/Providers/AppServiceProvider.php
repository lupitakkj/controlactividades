<?php

namespace App\Providers;

use App\Auth\ControlOperativoAuthorization;
use App\Models\User;
use Illuminate\Contracts\Auth\Access\Gate as GateContract;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Registrar antes de que Spatie añada sus concesiones directas en boot().
        $this->callAfterResolving(GateContract::class, function (GateContract $gate): void {
            $gate->before([ControlOperativoAuthorization::class, 'allows']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability): ?bool {
            if (in_array($ability, ['ver importacion pedidos', 'importar pedidos'], true)
                && $user->hasAnyRole(['Ventas', 'Gerencia Ventas'])) {
                return true;
            }

            return null;
        });

        foreach (['created', 'updated', 'deleted'] as $evento) {
            \Illuminate\Support\Facades\Event::listen('eloquent.'.$evento.': *',
                function (string $nombre, array $datos) use ($evento) {
                    app(\App\Services\AuditoriaSistema::class)->cambio($evento, $datos[0]);
                });
        }
    }
}
