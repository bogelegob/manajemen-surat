<!DOCTYPE html>
<html>
<head>
    <title>Preview Surat: {{ $surat->judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <a href="{{ route('surat.index') }}" class="btn btn-secondary mb-4">Kembali ke Daftar</a>

        <div class="row">
            <div class="col-md-4">
                <h3>Detail Surat</h3>
                <ul class="list-group">
                    <li class="list-group-item"><strong>Nomor:</strong> {{ $surat->nomor_surat }}</li>
                    <li class="list-group-item"><strong>Judul:</strong> {{ $surat->judul }}</li>
                    <li class="list-group-item"><strong>Tanggal:</strong> {{ $surat->tanggal_surat }}</li>
                    <li class="list-group-item"><strong>Pengirim:</strong> {{ $surat->pengirim }}</li>
                    <li class="list-group-item"><strong>Kategori:</strong> {{ $surat->kategori }}</li>
                </ul>
            </div>
            <div class="col-md-8">
                <h3>Preview Dokumen PDF</h3>

                <iframe src="{{ $url }}" width="100%" height="600px" style="border: none;"></iframe>

                {{-- <embed src="{{ $url }}" type="application/pdf" width="100%" height="600px" /> --}}
            </div>
        </div>
    </div>
</body>
</html>