<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

class KartuStockController extends Controller
{
    public function hitungStok()
    {
        $saldoAwalStok = 0;
        $saldoAwalStokRp = 0;

        $kartuStok = collect([
            (object)["tanggal"=>"2021-10-01","masuk"=>10,"keluar"=>0,"saldoQty"=>0,"masukRp"=>10000,"keluarRp"=>0,"saldoRp"=>0],
            (object)["tanggal"=>"2021-10-03","masuk"=>45,"keluar"=>0,"saldoQty"=>0,"masukRp"=>36000,"keluarRp"=>0,"saldoRp"=>0],
            (object)["tanggal"=>"2021-10-05","masuk"=>40,"keluar"=>0,"saldoQty"=>0,"masukRp"=>35000,"keluarRp"=>0,"saldoRp"=>0],
            (object)["tanggal"=>"2021-10-02","masuk"=>0,"keluar"=>5,"saldoQty"=>0,"masukRp"=>0,"keluarRp"=>0,"saldoRp"=>0],
            (object)["tanggal"=>"2021-10-04","masuk"=>0,"keluar"=>40,"saldoQty"=>0,"masukRp"=>0,"keluarRp"=>0,"saldoRp"=>0],
            (object)["tanggal"=>"2021-10-06","masuk"=>0,"keluar"=>35,"saldoQty"=>0,"masukRp"=>0,"keluarRp"=>0,"saldoRp"=>0],
        ]);

        //Sort dari tanggal mutasi secara ascending (Terlama ke terbaru)
        $sorted = $kartuStok->sortBy('tanggal')->values();

        $saldoQty = $saldoAwalStok;
        $saldoRp = $saldoAwalStokRp;

        //Hitung kartu stok
        $result = $sorted->map(function ($item) use (&$saldoQty, &$saldoRp) {

            //Hitung keluarRp pakai saldo sebelumnya
            if ($item->keluar > 0 && $saldoQty > 0) {
                $hargaSatuan = $saldoRp / $saldoQty;
                $item->keluarRp = round($hargaSatuan * $item->keluar);
            } else {
                $item->keluarRp = 0;
            }

            // Hitung saldo baru
            $saldoQty = $saldoQty + $item->masuk - $item->keluar;
            $saldoRp = $saldoRp + $item->masukRp - $item->keluarRp;

            // Set ke object
            $item->saldoQty = $saldoQty;
            $item->saldoRp = round($saldoRp);

            return $item;
        });

        return response()->json([
            'data' => $result
        ]);
    }
}
