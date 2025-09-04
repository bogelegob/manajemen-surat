<!DOCTYPE html>
<html>
<head>
    <title>Upload Surat Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Arsipkan Surat Baru</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nomor_surat" class="form-label">Nomor Surat</label>
                <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" required>
            </div>
            <div class="mb-3">
                <label for="judul" class="form-label">Judul/Perihal</label>
                <input type="text" class="form-control" id="judul" name="judul" required>
            </div>
             <div class="mb-3">
                <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
                <input type="date" class="form-control" id="tanggal_surat" name="tanggal_surat" required>
            </div>
             <div class="mb-3">
                <label for="pengirim" class="form-label">Pengirim</label>
                <input type="text" class="form-control" id="pengirim" name="pengirim" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-select" name="kategori" required>
                    <option value="Masuk">Surat Masuk</option>
                    <option value="Keluar">Surat Keluar</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="file_pdf" class="form-label">Upload File PDF</label>
                <input class="form-control" type="file" id="file_pdf" name="file_pdf" accept="application/pdf" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</body>
</html>