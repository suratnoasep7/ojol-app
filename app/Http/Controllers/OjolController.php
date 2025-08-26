<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OjolController extends Controller
{
    public function hitung(Request $request)
    {
        $request->validate([
            'harga_sebelum_markup' => 'required|numeric|min:0',
            'markup_persen' => 'required|numeric|min:0',
            'share_persen' => 'required|numeric|min:0|max:100'
        ]);

        $hargaSebelum = $request->input('harga_sebelum_markup');
        $markupPersen = $request->input('markup_persen');
        $sharePersen  = $request->input('share_persen');

        // Hitung harga setelah markup
        $hargaSetelahMarkup = $hargaSebelum + ($hargaSebelum * ($markupPersen / 100));

        // Hitung share ojol & net resto
        $shareOjol = $hargaSetelahMarkup * ($sharePersen / 100);
        $netResto  = $hargaSetelahMarkup - $shareOjol;

        return response()->json([
            'net_untuk_resto' => round($netResto),
            'share_untuk_ojol' => round($shareOjol)
        ]);
    }
}
