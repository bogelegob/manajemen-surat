<!DOCTYPE html>
<html>
<head>
    <title>Daftar Arsip Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Arsip Persuratan</h1>
        <a href="{{ route('surat.create') }}" class="btn btn-primary mb-3">Arsipkan Surat Baru</a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No. Surat</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($surats as $surat)
                    <tr>
                        <td>{{ $surat->nomor_surat }}</td>
                        <td>{{ $surat->judul }}</td>
                        <td>{{ $surat->tanggal_surat }}</td>
                        <td>{{ $surat->kategori }}</td>
                        <td>
                            <a href="{{ route('surat.show', $surat->id) }}" class="btn btn-info btn-sm">Lihat & Preview</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>