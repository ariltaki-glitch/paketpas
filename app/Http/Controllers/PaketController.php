<?php

namespace App\Http\Controllers;

use App\Http\Requests\PilihPaketRequest;
use App\Services\PaketService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function __construct(private readonly PaketService $paketService)
    {
    }

    /**
     * Menampilkan form. Nilai awal kolom diambil dari query string (?gb=12).
     */
    public function index(Request $request): View
    {
        return view('paket.index', [
            'gb' => $request->query('gb'),
            'hasil' => null,
        ]);
    }

    /**
     * Mengirim kebutuhan kuota ke PaketService lalu menampilkan hasilnya
     * pada view yang sama.
     */
    public function pilih(PilihPaketRequest $request): View
    {
        $hasil = $this->paketService->pilihPaket($request->integer('gb'));

        return view('paket.index', [
            'gb' => $request->integer('gb'),
            'hasil' => $hasil,
        ]);
    }
}
