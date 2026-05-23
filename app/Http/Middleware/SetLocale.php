<?php

namespace App\Http\Middleware;

use App\Models\Translation;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('locales.supported', ['en' => []]));

        // Determine locale from session, user preference, DB setting, or app default
        $locale = session('locale')
            ?? (Auth::check() ? Auth::user()->preferred_locale : null)
            ?? $this->getDefaultFromSettings()
            ?? config('app.locale', 'en');

        // Validate that the locale is supported
        if (!in_array($locale, $supported, true)) {
            $locale = config('app.locale', 'en');
        }

        App::setLocale($locale);

        try {
            \Carbon\Carbon::setLocale($locale);
        } catch (\Throwable) {
            // Carbon locale not critical
        }

        // Load DB translation overrides
        try {
            $overrides = Translation::getForLocale($locale);
            if (!empty($overrides)) {
                app('translator')->addLines($overrides, $locale);
            }
        } catch (\Throwable) {
            // DB may not be ready yet; skip gracefully
        }

        return $next($request);
    }

    private function getDefaultFromSettings(): ?string
    {
        try {
            $val = setting('default_locale');
            return $val ?: null;
        } catch (\Throwable) {
            return null;
        }
    }
}
