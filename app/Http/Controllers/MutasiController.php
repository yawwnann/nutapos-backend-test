<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MutasiController extends Controller
{
    public function hitungSaldo()
    {
        $saldoAwal = 100000;

        $mutasi = collect([
            (object)["tanggal"=>"2021-10-01","masuk"=>200000,"keluar"=>0,"saldo"=>0],
            (object)["tanggal"=>"2021-10-03","masuk"=>300000,"keluar"=>0,"saldo"=>0],
            (object)["tanggal"=>"2021-10-05","masuk"=>150000,"keluar"=>0,"saldo"=>0],
            (object)["tanggal"=>"2021-10-02","masuk"=>0,"keluar"=>100000,"saldo"=>0],
            (object)["tanggal"=>"2021-10-04","masuk"=>0,"keluar"=>150000,"saldo"=>0],
            (object)["tanggal"=>"2021-10-06","masuk"=>0,"keluar"=>50000,"saldo"=>0],
        ]);

        //Sort dari tanggal mutasi secara ascending (Terlama ke terbaru)
        $sorted = $mutasi->sortBy('tanggal')->values();

        //Hitung saldo berjalan
        $saldo = $saldoAwal;

        $result = $sorted->map(function ($item) use (&$saldo) {
            $saldo = $saldo + $item->masuk - $item->keluar;
            $item->saldo = $saldo;
            return $item;
        });

        return response()->json([
            'saldo_awal' => $saldoAwal,
            'data' => $result
        ]);
    }
}
