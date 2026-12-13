@extends('layouts.app')

@section('judul', 'PaketPas - Pemilih Paket Data Termurah')

@section('content')
    <h1>Pemilih Paket Data Termurah</h1>
    <p class="pengantar">
        Masukkan kebutuhan kuota internet Anda per bulan, lalu sistem memilih paket
        termurah yang mencukupi kebutuhan tersebut.
    </p>

    <section class="kartu" aria-labelledby="judul-form">
        <h2 id="judul-form">Cek paket Anda</h2>

        <form method="POST" action="{{ route('paket.pilih') }}" novalidate>
            @csrf

            <div class="kolom-input">
                <label for="gb">Kebutuhan kuota per bulan (GB)</label>
                <input type="text" id="gb" name="gb" inputmode="numeric" autocomplete="off" value="{{ old('gb', $gb) }}">
            </div>

            @error('gb')
                <p id="galat" class="galat" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="tombol-utama">Pilih Paket</button>
        </form>

        <div class="contoh">
            <span class="label-contoh">Coba contoh:</span>
            <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 3]) }}">3 GB</a>
            <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 12]) }}">12 GB</a>
            <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 20]) }}">20 GB</a>
            <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 45]) }}">45 GB</a>
        </div>

        @if ($hasil !== null)
            <div id="hasil" role="status" data-status="{{ $hasil['valid'] ? 'sukses' : 'ditolak' }}" class="hasil">
                @if ($hasil['valid'])
                    <p id="hasil-paket">Paket {{ $hasil['paket_gb'] }} GB</p>
                    <p id="hasil-harga">Rp{{ number_format($hasil['harga'], 0, ',', '.') }}</p>
                    <p id="hasil-sisa">Sisa kuota {{ $hasil['sisa_gb'] }} GB</p>
                @else
                    <p id="hasil-pesan">{{ $hasil['pesan'] }}</p>
                @endif
            </div>
        @endif
    </section>

    <section class="kartu" aria-labelledby="judul-daftar-paket">
        <h2 id="judul-daftar-paket">Daftar paket</h2>

        <table class="tabel-paket">
            <thead>
                <tr>
                    <th scope="col">Paket</th>
                    <th scope="col">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach (\App\Services\PaketService::DAFTAR_PAKET as $ukuranGb => $harga)
                    <tr>
                        <td>Paket {{ $ukuranGb }} GB</td>
                        <td>Rp{{ number_format($harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
