<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrCode;
use App\Models\Scan;
use Jenssegers\Agent\Agent;

class RedirectController extends Controller
{
    public function go(Request $request, $slug)
    {
        $qrcode = QrCode::where('slug', $slug)->firstOrFail();

        // 🔍 TRACKING
        $agent = new Agent();

Scan::create([
    'qr_code_id' => $qrcode->id,
    'ip_address' => $request->ip(),
    'country'    => 'Unknown',
    'city'       => 'Unknown',
    'device'     => $agent->device(),
    'browser'    => $agent->browser(),
    'os'         => $agent->platform(),
]);

        //  REDIRECTION
        if ($qrcode->type === 'menu') {
            return redirect()->route('menu.show', $qrcode->id);
        }

        if ($qrcode->type === 'calendar') {
            return app(CalendarController::class)->redirect($slug);
        }

        if ($qrcode->type === 'vcard') {
            return app(VcardController::class)->show($slug);
        }

        return redirect('/');
    }
}