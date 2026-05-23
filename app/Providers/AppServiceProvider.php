<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (Schema::hasTable('settings')) {
                // Fetch SMTP settings
                $mailHost = setting('smtp_host');
                if ($mailHost) {
                    $config = array(
                        'transport' => 'smtp',
                        'host'       => $mailHost,
                        'port'       => setting('smtp_port', 587),
                        'encryption' => setting('smtp_encryption', 'tls'),
                        'username'   => setting('smtp_username'),
                        'password'   => setting('smtp_password'),
                        'timeout'    => null,
                        'local_domain' => env('MAIL_EHLO_DOMAIN'),
                    );
                    Config::set('mail.mailers.smtp', $config);
                    
                    Config::set('mail.from.address', setting('smtp_from_email', env('MAIL_FROM_ADDRESS')));
                    Config::set('mail.from.name', setting('smtp_from_name', env('MAIL_FROM_NAME')));
                }
            }
        } catch (\Exception $e) {
            // Ignore if DB not ready
        }
    }
}
