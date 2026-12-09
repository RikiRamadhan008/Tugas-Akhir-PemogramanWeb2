<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('cari', ''));

        $query = Pelanggan::withCount('transaksi');

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('id_pelanggan', 'like', "%{$kataKunci}%")
                    ->orWhere('no_hp', 'like', "%{$kataKunci}%");
            })->orderBy('nama');
        } else {
            $query->orderBy('id_pelanggan');
        }

        $daftarPelanggan = $query->get();

        return view('pelanggan.index', compact('daftarPelanggan', 'kataKunci'));
    }

    public function create(): View
    {
        $idBaru = Pelanggan::generateId();

        return view('pelanggan.create', compact('idBaru'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'regex:/^[0-9]{8,15}$/'],
            'alamat' => ['required', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama pelanggan tidak boleh kosong!',
            'no_hp.required' => 'Nomor HP tidak boleh kosong!',
            'no_hp.regex' => 'Nomor HP harus berupa angka (8-15 digit)!',
            'alamat.required' => 'Alamat tidak boleh kosong!',
        ]);

        Pelanggan::create([
            'id_pelanggan' => Pelanggan::generateId(),
            'nama' => trim($data['nama']),
            'no_hp' => trim($data['no_hp']),
            'alamat' => trim($data['alamat']),
        ]);

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Data pelanggan berhasil disimpan!');
    }

    public function show(Pelanggan $pelanggan): View
    {
        $pelanggan->load([
            'transaksi' => fn ($q) => $q->with('pembayaran')->orderByDesc('created_at'),
        ]);

        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'regex:/^[0-9]{8,15}$/'],
            'alamat' => ['required', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama pelanggan tidak boleh kosong!',
            'no_hp.required' => 'Nomor HP tidak boleh kosong!',
            'no_hp.regex' => 'Nomor HP harus berupa angka (8-15 digit)!',
            'alamat.required' => 'Alamat tidak boleh kosong!',
        ]);

        $pelanggan->update([
            'nama' => trim($data['nama']),
            'no_hp' => trim($data['no_hp']),
            'alamat' => trim($data['alamat']),
        ]);

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        if ($pelanggan->transaksi()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Gagal menghapus pelanggan! Pelanggan masih memiliki data transaksi aktif.');
        }

        try {
            $pelanggan->delete();
        } catch (QueryException) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Gagal menghapus pelanggan! Pelanggan masih terhubung dengan transaksi.');
        }

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Data pelanggan berhasil dihapus!');
    }
}
