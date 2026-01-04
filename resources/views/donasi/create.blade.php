@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">Buat Galang Dana Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Campaign</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Bantu Korban Banjir Garut">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Target Dana (Rp)</label>
                            <input type="number" name="target_dana" class="form-control" placeholder="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control" value="Mahasiswa ITG">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar Utama (Wajib)</label>
                        <input type="file" name="gambar" class="form-control" required>
                        <small class="text-muted">Format: jpg, png, jpeg. Max 2MB.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Cerita / Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Ceritakan kenapa penggalangan dana ini dilakukan..."></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Terbitkan Campaign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection