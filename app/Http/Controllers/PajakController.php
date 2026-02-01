<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PajakController extends Controller
{
      public function hitungPajak(Request $request)
    {
        $total = $request->input('total');
        $persenPajak = $request->input('persen_pajak');

        $netSales = $total / (1 + ($persenPajak / 100));
        $pajakRp  = $total - $netSales;

        return response()->json([
            'net_sales' => round($netSales, 2),
            'pajak_rp'  => round($pajakRp, 2)
        ]);
    }
}
