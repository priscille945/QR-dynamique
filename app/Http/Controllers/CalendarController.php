<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrCode;
use App\Models\CalendarContent;

class CalendarController extends Controller
{
    public function redirect($slug)
    {
        $qrcode = QrCode::where("slug", $slug)->firstOrFail();
        $currentMonth = 1;

        $content = CalendarContent::where("qr_code_id", $qrcode->id)
            ->whereMonth("start_date", "<=", $currentMonth)
            ->whereMonth("end_date", ">=", $currentMonth)
            ->first();

        if ($content) {
            return redirect($content->url);
        }

        return abort(404);
    }
}