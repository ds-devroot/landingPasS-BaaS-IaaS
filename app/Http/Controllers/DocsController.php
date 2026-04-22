<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocsController extends Controller
{
    /**
     * Documentation segments mapping to components.
     */
    protected array $segments = [
        'prolog'         => 'Docs/Prolog',
        'authentication' => 'Docs/Authentication',
        'projects'       => 'Docs/Projects',
        'whatsapp'       => 'Docs/WhatsApp',
        'telegram'       => 'Docs/Telegram',
        'database'       => 'Docs/Database',
        'webhooks'       => 'Docs/Webhooks',
        'storage'        => 'Docs/Storage',
        'rate-limits'    => 'Docs/RateLimits',
        'short-url'      => 'Docs/ShortUrl',
        'analytics'      => 'Docs/Analytics',
    ];

    /**
     * Display the API documentation page for a specific segment.
     */
    public function show(?string $segment = null): mixed
    {
        // Redirect if no segment is specified
        if (!$segment) {
            return redirect()->route('docs', ['segment' => 'prolog']);
        }

        // Default to prolog if segment is unrecognized
        $component = $this->segments[$segment] ?? $this->segments['prolog'];

        return Inertia::render($component, [
            'currentSegment' => $segment,
            'baseUrl'        => config('app.url') . '/api/v1',
        ]);
    }
}
