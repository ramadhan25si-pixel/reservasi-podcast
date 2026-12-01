<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDokumentasiRequest;
use App\Models\Reservasi;

class DokumentasiFotoController extends Controller
{
    public function store(StoreDokumentasiRequest $request, Reservasi $reservasi)
    {
        foreach (['sebelum', 'sesudah'] as $jenis) {
            foreach ($request->file("foto_$jenis", []) as $file) {
                $reservasi->dokumentasi()->create([
                    'jenis_foto'   => $jenis,
                    'file_foto'    => $file->store("dokumentasi/{$reservasi->id}", 'public'),
                    'waktu_unggah' => now(),
                    'keterangan'   => $request->keterangan,
                ]);
            }
        }

        return redirect()->route('reservations.show', $reservasi)
            ->with('success', 'Dokumentasi kondisi ruangan berhasil disimpan.');
    }
}