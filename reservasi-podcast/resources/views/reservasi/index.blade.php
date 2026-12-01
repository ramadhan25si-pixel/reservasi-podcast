@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
<h2>RESERVASI SAYA</h2>

<div class="table-wrap">
    <table class="calendar">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Ruangan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasi as $r)
                @php
                    $kelas = match ($r->status_reservasi) {
                        'disetujui', 'selesai' => 'badge-booked',
                        'pending'              => 'badge-pending',
                        default                => 'badge-maint',
                    };
                @endphp
                <tr>
                    <td>{{ $r->kode }}</td>
                    <td>{{ $r->tanggal_reservasi->locale('id')->translatedFormat('d M Y') }}</td>
                    <td>{{ substr($r->waktu_mulai, 0, 5) }} - {{ substr($r->waktu_selesai, 0, 5) }}</td>
                    <td>{{ $r->ruang->nama_ruang }}</td>
                    <td><span class="badge {{ $kelas }}">{{ strtoupper($r->status_reservasi) }}</span></td>
                    <td><a class="btn-sm" href="{{ route('reservations.show', $r) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada reservasi. Ajukan reservasi pertama Anda.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<a href="{{ route('reservations.create') }}" class="btn-primary">+ AJUKAN RESERVASI RUANG PODCAST</a>
@endsection