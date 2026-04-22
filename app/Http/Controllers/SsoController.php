<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SsoController extends Controller
{
    /**
     * Generate a signed URL and redirect to the Console.
     */
    public function launch(Request $request)
    {
        $user = $request->user();

        // Sign for Console (8001)
        $currentRoot = URL::to('/');
        URL::forceRootUrl('http://localhost:8001');
        
        $ssoUrl = URL::temporarySignedRoute(
            'sso.login', 
            now()->addMinutes(5), 
            ['user_id' => $user->id]
        );

        URL::forceRootUrl($currentRoot);
        
        return response()->json([
            'url' => $ssoUrl
        ]);
    }
}
