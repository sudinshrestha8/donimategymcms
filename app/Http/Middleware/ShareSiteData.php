<?php

namespace App\Http\Middleware;

use App\Cms\SettingsRegistry;
use App\Models\Brand;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shares the CMS-managed globals (company details, theme, menus, footer) with public pages.
 */
class ShareSiteData
{
    public function __construct(private SettingsRegistry $settings) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Inertia::share([
            'site' => fn (): array => $this->settings->values('site'),
            'theme' => fn (): array => $this->settings->values('theme'),
            'navigation' => fn (): array => $this->settings->values('navigation'),
            'footer' => fn (): array => $this->settings->values('footer'),
            'brands' => fn (): array => Brand::query()
                ->active()
                ->get(['id', 'name', 'short_name', 'logo', 'icon', 'accent_color', 'url'])
                ->toArray(),
        ]);

        return $next($request);
    }
}
