<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\Scan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function index()
    {
        $qrcodes = QrCode::where('user_id', auth()->id())->get();
        return view('dashboard', compact('qrcodes'));
    }

    public function stats($id)
{
    $qr = QrCode::where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    $scans = Scan::where('qr_code_id', $id)->latest()->get();

    // Scans par jour
    $scansByDay = Scan::where('qr_code_id', $id)
        ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    // Par appareil
    $scansByDevice = Scan::where('qr_code_id', $id)
        ->selectRaw('device, COUNT(*) as total')
        ->groupBy('device')
        ->get();

    // Par navigateur
    $scansByBrowser = Scan::where('qr_code_id', $id)
        ->selectRaw('browser, COUNT(*) as total')
        ->groupBy('browser')
        ->get();

    return view('stats', compact('qr', 'scans', 'scansByDay', 'scansByDevice', 'scansByBrowser'));
}
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'destination_url' => 'required|url',
        ]);

        QrCode::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'slug' => Str::random(8),
            'destination_url' => $request->destination_url,
        ]);

        return redirect('/dashboard')->with('success', 'QR Code créé avec succès !');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'destination_url' => 'required|url',
        ]);

        QrCode::where('id', $id)
              ->where('user_id', auth()->id())
              ->update(['destination_url' => $request->destination_url]);

        return redirect('/dashboard')->with('success', 'QR Code mis à jour !');
    }
    public function schedule(Request $request, $id)
        {
    $qr = QrCode::where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    $schedules = [];
    foreach ($request->start as $key => $start) {
        $schedules[] = [
            'start' => (int)$start,
            'end' => (int)$request->end[$key],
            'url' => $request->url[$key],
            'label' => $request->label[$key],
        ];
    }

    $qr->update(['schedules' => $schedules]);

    return redirect()->route('qrcodes.stats', $id)
                     ->with('success', 'Horaires mis à jour !');
}

    public function destroy($id)
    {
        QrCode::where('id', $id)
              ->where('user_id', auth()->id())
              ->delete();
        return redirect('/dashboard')->with('success', 'QR Code supprimé !');
    }
}