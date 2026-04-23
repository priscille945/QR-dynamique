<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\Vcard;
use Illuminate\Http\Request;

class VcardController extends Controller
{
    public function show($slug)
    {
        $qrcode = QrCode::where("slug", $slug)->firstOrFail();
        $vcard = Vcard::where("qr_code_id", $qrcode->id)->firstOrFail();
        return view("vcard.show", compact("vcard"));
    }

    public function update(Request $request, $qr_code_id)
    {
        $vcard = Vcard::where("qr_code_id", $qr_code_id)->firstOrFail();
        $vcard->update([
            "name"    => $request->name,
            "phone"   => $request->phone,
            "email"   => $request->email,
            "company" => $request->company,
            "poste"   => $request->poste,
        ]);
        return back()->with("success", "Carte de visite mise a jour !");
    }
}