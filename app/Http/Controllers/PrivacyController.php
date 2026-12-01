<?php

namespace App\Http\Controllers;

use App\Models\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class PrivacyController extends Controller
{
    public function __invoke(): View|Response
    {
        $settings = SiteSettings::current();

        if (! $settings->hasPrivacyNotice()) {
            abort(404);
        }

        return view('privacy.index', [
            'settings' => $settings,
            'title' => 'Aviso de privacidad',
            'description' => 'Aviso de privacidad de '.$settings->site_name.'.',
            'canonical' => route('privacy.index'),
        ]);
    }
}
