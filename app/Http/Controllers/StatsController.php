<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Scan;
use App\Models\QrCode;
class StatsController extends Controller
{
   

public function show($id)
{
    $qrcode = QrCode::findOrFail($id);

    $scans = Scan::where('qrcode_id', $id)
        ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->get();

    return view('stats.show', compact('scans', 'qrcode'));
}
}
