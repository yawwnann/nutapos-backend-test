<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarkupRestoController extends Controller
{
    public function hitungShareOjol(Request $request)
    {
        $hargaAwal = $request->input('harga_sebelum_markup');
        $markup = $request->input('markup_persen');
        $share = $request->input('share_persen');

    $hargaMarkup = $hargaAwal + ($hargaAwal * $markup / 100);
    $shareOjol = $hargaMarkup * $share / 100;
    $netResto = $hargaMarkup - $shareOjol;

        return response()->json([
            'net_untuk_resto' => $netResto,
            'share_untuk_ojol' => $shareOjol
        ]);
    }

}
