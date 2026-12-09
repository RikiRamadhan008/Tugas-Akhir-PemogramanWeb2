<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('cari', ''));

        $query = Layanan::withCount('transaksi');

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama_layanan', 'like', "%{$kataKunci}%")
                    ->orWhere('id_layanan', 'like', "%{$kataKunci}%")
                    ->orWhere('deskripsi', 'like', "%{$kataKunci}%");
            });
        }

        $daftarLayanan = $query->orderBy('id_layanan')->get();

        return view('layanan.index', compact('daftarLayanan', 'kataKunci'));
    }

    public function create(): View
    {
        $idBaru = Layanan::generateId();

        return view('layanan.create', compact('idBaru'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100', 'unique:layanan,nama_layanan'],
            'harga_per_kg' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'estimasi_hari' => ['required', 'integer', 'min:0', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama_layanan.required' => 'Nama layanan tidak boleh kosong!',
            'nama_layanan.unique' => 'Nama layanan sudah terdaftar!',
            'harga_per_kg.required' => 'Harga per Kg tidak boleh kosong!',
            'harga_per_kg.numeric' => 'Harga per Kg harus berupa angka!',
            'harga_per_kg.gt' => 'Harga per Kg harus lebih dari 0!',
            'estimasi_hari.required' => 'Estimasi pengerjaan harus diisi!',
            'estimasi_hari.integer' => 'Estimasi pengerjaan harus berupa angka bulat!',
        ]);

        Layanan::create([
            'id_layanan' => Layanan::generateId(),
            'nama_layanan' => trim($data['nama_layanan']),
            'harga_per_kg' => (float) $data['harga_per_kg'],
            'estimasi_hari' => (int) $data['estimasi_hari'],
            'deskripsi' => isset($data['deskripsi']) ? trim((string) $data['deskripsi']) : null,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('layanan.index')
            ->with('sukses', 'Master layanan berhasil ditambahkan!');
    }

    public function edit(Layanan $layanan): View
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $data = $request->validate([
            'nama_layanan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('layanan', 'nama_layanan')->ignore($layanan->id_layanan, 'id_layanan'),
            ],
            'harga_per_kg' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'estimasi_hari' => ['required', 'integer', 'min:0', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama_layanan.required' => 'Nama layanan tidak boleh kosong!',
            'nama_layanan.unique' => 'Nama layanan sudah digunakan layanan lain!',
            'harga_per_kg.required' => 'Harga per Kg tidak boleh kosong!',
            'harga_per_kg.numeric' => 'Harga per Kg harus berupa angka!',
            'harga_per_kg.gt' => 'Harga per Kg harus lebih dari 0!',
            'estimasi_hari.required' => 'Estimasi pengerjaan harus diisi!',
        ]);

        $layanan->update([
            'nama_layanan' => trim($data['nama_layanan']),
            'harga_per_kg' => (float) $data['harga_per_kg'],
            'estimasi_hari' => (int) $data['estimasi_hari'],
            'deskripsi' => isset($data['deskripsi']) ? trim((string) $data['deskripsi']) : null,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('layanan.index')
            ->with('sukses', 'Data layanan berhasil diperbarui!');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        if ($layanan->transaksi()->exists()) {
            return redirect()->route('layanan.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan pada transaksi. Nonaktifkan layanan jika tidak dipakai lagi.');
        }

        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('sukses', 'Data layanan berhasil dihapus!');
    }
}
