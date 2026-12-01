<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreDokumentasiRequest extends FormRequest
{
    private const MAKS_FOTO = 5;

    public function authorize(): bool
    {
        // Hanya pemilik reservasi
        return $this->route('reservasi')->user_id === auth()->id();
    }

    public function rules(): array
    {
        $aturanFoto = ['image', 'mimes:jpg,jpeg,png', 'max:2048'];

        return [
            'foto_sebelum'   => ['nullable', 'array', 'max:' . self::MAKS_FOTO],
            'foto_sebelum.*' => $aturanFoto,
            'foto_sesudah'   => ['nullable', 'array', 'max:' . self::MAKS_FOTO],
            'foto_sesudah.*' => $aturanFoto,
            'keterangan'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto_sebelum.max'        => 'Maksimal ' . self::MAKS_FOTO . ' foto sebelum penggunaan.',
            'foto_sesudah.max'        => 'Maksimal ' . self::MAKS_FOTO . ' foto sesudah penggunaan.',
            'foto_sebelum.*.image'    => 'File foto sebelum harus berupa gambar.',
            'foto_sesudah.*.image'    => 'File foto sesudah harus berupa gambar.',
            'foto_sebelum.*.mimes'    => 'Foto sebelum harus berformat JPG atau PNG.',
            'foto_sesudah.*.mimes'    => 'Foto sesudah harus berformat JPG atau PNG.',
            'foto_sebelum.*.max'      => 'Ukuran tiap foto sebelum maksimal 2 MB.',
            'foto_sesudah.*.max'      => 'Ukuran tiap foto sesudah maksimal 2 MB.',
            'foto_sebelum.*.uploaded' => 'Foto sebelum gagal diunggah, ukuran file terlalu besar.',
            'foto_sesudah.*.uploaded' => 'Foto sesudah gagal diunggah, ukuran file terlalu besar.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $reservasi   = $this->route('reservasi');
            $sebelumBaru = count($this->file('foto_sebelum', []));
            $sesudahBaru = count($this->file('foto_sesudah', []));

            if ($reservasi->status_reservasi !== 'disetujui') {
                $validator->errors()->add('foto_sebelum', 'Foto hanya bisa diunggah untuk reservasi yang sudah disetujui.');
                return;
            }

            if ($sebelumBaru + $sesudahBaru === 0) {
                $validator->errors()->add('foto_sebelum', 'Pilih minimal satu foto untuk diunggah.');
                return;
            }

            $sebelumAda = $reservasi->dokumentasi()->where('jenis_foto', 'sebelum')->count();
            $sesudahAda = $reservasi->dokumentasi()->where('jenis_foto', 'sesudah')->count();

            if ($sebelumAda + $sebelumBaru > self::MAKS_FOTO) {
                $validator->errors()->add('foto_sebelum', 'Total foto sebelum penggunaan maksimal ' . self::MAKS_FOTO . ' (sudah ada ' . $sebelumAda . ').');
            }

            if ($sesudahAda + $sesudahBaru > self::MAKS_FOTO) {
                $validator->errors()->add('foto_sesudah', 'Total foto sesudah penggunaan maksimal ' . self::MAKS_FOTO . ' (sudah ada ' . $sesudahAda . ').');
            }

            if ($sesudahBaru > 0 && ($sebelumAda + $sebelumBaru) === 0) {
                $validator->errors()->add('foto_sesudah', 'Unggah foto sebelum penggunaan terlebih dahulu.');
            }
        }];
    }
}