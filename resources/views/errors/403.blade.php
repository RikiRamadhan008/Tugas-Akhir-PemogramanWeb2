@extends('layout.app')

@section('judul', 'Akses Ditolak (403)')

@section('konten')
    <div class="card" style="max-width: 560px; margin: 40px auto; text-align: center; padding: 36px 28px;">
        <div style="display:flex; justify-content:center; margin-bottom: 14px; color: #E0E0E0;">@include('komponen.ikon', ['nama' => 'kunci', 'ukuran' => 44])</div>
        <h1 style="font-size: 24px; color: #FFFFFF; margin-bottom: 10px;">403 — Akses Ditolak</h1>
        <p style="color: #9E9E9E; margin-bottom: 24px;">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini.' }}
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-primer">Kembali ke Dashboard</a>
    </div>
@endsection
