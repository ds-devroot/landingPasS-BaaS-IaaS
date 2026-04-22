<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\SystemSetting;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'seo' => [
                'title_suffix' => SystemSetting::get('seo_title_suffix', 'Infrastructure PaaS'),
                'meta_description' => SystemSetting::get('seo_meta_description'),
                'meta_keywords' => SystemSetting::get('seo_meta_keywords'),
                'google_analytics_id' => SystemSetting::get('seo_google_analytics_id'),
                'robots' => SystemSetting::get('seo_robots_index', 'index, follow'),
            ],
        ];
    }
}
