<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\QrCode as QrCodeModel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index($qr_code_id)
    {
        // ✅ Utilise QrCodeModel (l'alias) au lieu de QrCode
        $qrCode = QrCodeModel::findOrFail($qr_code_id);
        $menuItems = MenuItem::where('qr_code_id', $qr_code_id)->get();
        return view('menu.index', compact('qrCode', 'menuItems'));
    }

    public function store(Request $request, $qr_code_id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        MenuItem::create([
            'qr_code_id'   => $qr_code_id,
            'name'         => $request->name,
            'price'        => $request->price,
            'description'  => $request->description,
            'is_available' => true,
        ]);

        return back()->with('success', 'Plat ajouté avec succès !');
    }

    public function toggleAvailability($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->is_available = !$item->is_available;
        $item->save();
        return back()->with('success', 'Statut mis à jour !');
    }

    public function destroy($id)
    {
        MenuItem::findOrFail($id)->delete();
        return back()->with('success', 'Article supprimé.');
    }

    public function show($id)
    {
        $qrCode    = QrCodeModel::findOrFail($id);
        $menuItems = MenuItem::where('qr_code_id', $id)->get();
        return view('menu.show', compact('qrCode', 'menuItems'));
    }

    public function dashboard($qr_code_id)
{
    $qrCode    = QrCodeModel::findOrFail($qr_code_id);
    $menuItems = MenuItem::where('qr_code_id', $qr_code_id)->get();

    
    $qrCodeImage = preg_replace(
        '/<\?xml[^>]+>\n?/',
        '',
        QrCode::size(200)->generate(route('menu.show', $qrCode->id))
    );

    return view('menu.index', compact('menuItems', 'qrCode', 'qrCodeImage'));
}
}