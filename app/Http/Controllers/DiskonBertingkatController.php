<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DiskonBertingkatController extends Controller
{
    public function hitungDiskon(Request $request)
    {
        $totalAwal = $request->input('total_sebelum_diskon');
        $discounts = $request->input('discounts');

        $sisaHarga = $totalAwal;

        foreach ($discounts as $item) {
            $sisaHarga -= $sisaHarga * ($item['diskon'] / 100);
        }

        return response()->json([
            'total_diskon' => $totalAwal - $sisaHarga,
            'total_harga_setelah_diskon' => $sisaHarga
        ]);
    }

}
