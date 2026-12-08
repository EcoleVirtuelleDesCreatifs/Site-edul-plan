<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Payment\CinetPayGateway;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SimulationGateway;
use App\Services\Payment\TransfertGateway;
use App\Services\Sms\HttpSmsSender;
use App\Services\Sms\LogSmsSender;
use App\Services\Sms\SmsSender;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsSender::class, fn () => config('services.sms.driver') === 'http' ? new HttpSmsSender : new LogSmsSender);
        $this->app->bind(PaymentGateway::class, fn () => match (config('services.payment.driver')) {
            'cinetpay' => new CinetPayGateway,
            'simulation' => new SimulationGateway,
            default => new TransfertGateway,
        });
    }

    public function boot(): void
    {
        Carbon::setLocale('fr');
        setlocale(LC_TIME, 'fr_FR.UTF-8', 'fr_FR', 'fr');
        Paginator::useBootstrapFive();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Droits du back-office : @can('demandes.decider') …
        foreach (array_keys(config('eduplan.permissions', [])) as $permission) {
            Gate::define($permission, fn (User $user) => $user->estStaff() && $user->statut === 'actif' && $user->peut($permission));
        }

        // Limites anti-abus
        RateLimiter::for('otp', fn (Request $r) => [Limit::perMinute(3)->by($r->ip()), Limit::perHour(10)->by($r->ip())]);
        RateLimiter::for('connexion', fn (Request $r) => Limit::perMinute(6)->by(($r->input('identifiant') ?? $r->input('email')).'|'.$r->ip()));
        RateLimiter::for('formulaires', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('paiement', fn (Request $r) => Limit::perMinute(30)->by($r->user()?->id ?: $r->ip()));

        // Notifications de la barre du haut (espace parent et back-office)
        View::composer(['layouts.app'], function ($view) {
            $u = auth()->user();
            if ($u) {
                $view->with('notifsNonLues', $u->unreadNotifications()->count())
                    ->with('notifsRecentes', $u->notifications()->latest()->limit(6)->get());
            }
        });
    }
}
