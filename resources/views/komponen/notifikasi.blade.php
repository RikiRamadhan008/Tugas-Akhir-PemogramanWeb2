@if (session('sukses'))
    <div class="alert alert-sukses" role="alert">
        <div><strong>Berhasil:</strong> {{ session('sukses') }}</div>
        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <div><strong>Peringatan:</strong> {{ session('error') }}</div>
        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info" role="alert">
        <div>{{ session('info') }}</div>
        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <div>
            <strong>Periksa kembali input Anda:</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
    </div>
@endif
