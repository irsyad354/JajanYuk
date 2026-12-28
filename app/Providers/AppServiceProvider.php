<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.jajan');
        Paginator::defaultSimpleView('vendor.pagination.jajan');
        Carbon::setLocale('id');

        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject('Buat kata sandi baru JajanYuk')
            ->greeting('Halo, '.$user->name)
            ->line('Ada permintaan mengganti kata sandi akunmu. Tautan ini berlaku 60 menit.')
            ->action('Buat kata sandi baru', route('auth.sandi-baru', ['token' => $token, 'email' => $user->email]))
            ->line('Kalau bukan kamu yang meminta, abaikan email ini.')
            ->salutation('JajanYuk'));

        // Di balik proxy HTTPS yang tidak meneruskan skema, ikuti skema APP_URL
        // agar aset dan tautan tidak terblokir sebagai mixed content.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
