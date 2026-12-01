@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
@php
    $kelas = match ($reservasi->status_reservasi) {
        'disetujui', 'selesai' => 'badge-booked',
        'pending'              => 'badge-pending',
        default                => 'badge-maint',
    };
    $statusFoto = fn ($kumpulan) => $reservasi->status_reservasi === 'selesai'
        ? 'Terverifikasi'
        : ($kumpulan->isNotEmpty() ? 'Terunggah' : 'Menunggu Upload');
@endphp

<a href="{{ route('reservations.index') }}" class="btn-sm">&lt; Kembali</a>

<h2 style="margin-top:16px;">DETAIL RESERVASI #{{ $reservasi->kode }}</h2>

<p class="info">Status Reservasi: <span class="badge {{ $kelas }}">{{ strtoupper($reservasi->status_reservasi) }}</span></p>
<p class="info">Jadwal: {{ $reservasi->tanggal_reservasi->locale('id')->translatedFormat('d F Y') }}
    ({{ substr($reservasi->waktu_mulai, 0, 5) }} - {{ substr($reservasi->waktu_selesai, 0, 5) }} WIB)</p>
<p class="info">Ruangan: {{ $reservasi->ruang->nama_ruang }}</p>
<p class="info">Keperluan: {{ $reservasi->keperluan }}</p>
@if ($reservasi->fasilitas->isNotEmpty())
    <p class="info">Fasilitas:
        @foreach ($reservasi->fasilitas as $f)
            {{ $f->nama_fasilitas }} ({{ $f->pivot->jumlah_digunakan }}){{ $loop->last ? '' : ',' }}
        @endforeach
    </p>
@endif

<h3 style="margin-top:28px;">DOKUMENTASI KONDISI RUANGAN &amp; FASILITAS</h3>

@if ($errors->any())
    <div class="alert-error">
        <strong>Periksa kembali isian Anda:</strong>
        <ul>
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="upload-grid">
    <div class="box">
        <strong>FOTO SEBELUM PENGGUNAAN</strong>
        <div class="thumbs">
            @forelse ($sebelum as $foto)
                <a href="{{ asset('storage/' . $foto->file_foto) }}" target="_blank">
                    <img src="{{ asset('storage/' . $foto->file_foto) }}" alt="Foto sebelum penggunaan">
                </a>
            @empty
                <div class="placeholder">Belum ada foto</div>
            @endforelse
        </div>
        <p class="meta">Waktu unggah:
            {{ $sebelum->isNotEmpty() ? $sebelum->max('waktu_unggah')->format('d/m/y H:i') : 'Belum diunggah' }}</p>
        <p class="meta">Status: <span class="badge badge-free">{{ $statusFoto($sebelum) }}</span></p>
    </div>

    <div class="box">
        <strong>FOTO SESUDAH PENGGUNAAN</strong>
        <div class="thumbs">
            @forelse ($sesudah as $foto)
                <a href="{{ asset('storage/' . $foto->file_foto) }}" target="_blank">
                    <img src="{{ asset('storage/' . $foto->file_foto) }}" alt="Foto sesudah penggunaan">
                </a>
            @empty
                <div class="placeholder">Belum ada foto</div>
            @endforelse
        </div>
        <p class="meta">Waktu unggah:
            {{ $sesudah->isNotEmpty() ? $sesudah->max('waktu_unggah')->format('d/m/y H:i') : 'Belum diunggah' }}</p>
        <p class="meta">Status: <span class="badge badge-free">{{ $statusFoto($sesudah) }}</span></p>
    </div>
</div>

@if ($reservasi->status_reservasi === 'disetujui')
    <form method="POST" action="{{ route('dokumentasi.store', $reservasi) }}" enctype="multipart/form-data" class="form">
        @csrf

        <div class="row">
            <label for="foto_sebelum">Foto Sebelum</label>
            <input type="file" name="foto_sebelum[]" id="foto_sebelum" accept="image/png,image/jpeg" multiple>
        </div>

        <div class="row">
            <label for="foto_sesudah">Foto Sesudah</label>
            <input type="file" name="foto_sesudah[]" id="foto_sesudah" accept="image/png,image/jpeg" multiple>
        </div>

        <div class="row">
            <label for="keterangan">Keterangan Kondisi</label>
            <input type="text" name="keterangan" id="keterangan" maxlength="255"
                   placeholder="Contoh: Alat lengkap dan ruangan bersih" value="{{ old('keterangan') }}">
        </div>

        <p class="meta">JPG atau PNG, maksimal 5 foto per jenis, maksimal 2 MB per foto.</p>
        <button type="submit" class="btn-primary" style="margin-top:8px; border:0; cursor:pointer;">Simpan Dokumentasi</button>
    </form>
@elseif ($reservasi->status_reservasi === 'pending')
    <p class="meta">Unggah foto tersedia setelah reservasi disetujui admin.</p>
@endif
@endsection