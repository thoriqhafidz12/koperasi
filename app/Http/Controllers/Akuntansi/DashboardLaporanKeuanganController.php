<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardLaporanKeuanganController extends Controller
{
    public function index(): View
    {
        $today = date('Y-m-d');

        return view('akuntansi.dashboard-laporan-keuangan', [
            'titlePage' => 'Dashboard Laporan Keuangan',
            'tglAwal' => date('Y-m-01'),
            'tglAkhir' => date('Y-m-t'),
            'today' => $today,
            'objectFilter' => [[
                'name' => 'jAkun',
                'label' => 'Kode Objek',
                'placeholder' => 'Cari kode atau nama objek',
                'type' => 'autocomplete',
                'col' => 'col-12 col-md-6 col-lg-4',
                'required' => false,
                'autocomplete' => [
                    'url' => route('api.objek.search'),
                    'textField' => 'text',
                    'valueField' => 'id',
                ],
            ]],
            'reportUrls' => [
                'labarugi' => [
                    'load' => route('rpt-labarugi.load'),
                    'pdf' => route('rpt-labarugi.pdf'),
                    'excel' => route('rpt-labarugi.excel'),
                ],
                'neraca' => [
                    'load' => route('rpt-neraca.load'),
                    'pdf' => route('rpt-neraca.pdf'),
                    'excel' => route('rpt-neraca.excel'),
                ],
                'jurnal' => [
                    'load' => route('rpt-jurnal.load'),
                    'pdf' => route('rpt-jurnal.pdf'),
                    'excel' => route('rpt-jurnal.excel'),
                ],
                'bukubesar' => [
                    'load' => route('rpt-buku-besar.load'),
                    'pdf' => route('rpt-buku-besar.pdf'),
                    'excel' => route('rpt-buku-besar.excel'),
                ],
            ],
        ]);
    }
}
