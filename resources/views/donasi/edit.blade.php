@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary">Edit Program Donasi</h5>
                </div>
                <div class="card-body">
                    {{-- Form harus punya enctype untuk upload file --}}
                    <form action="{{ route('donasi.update', $donasi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- WAJIB ADA UNTUK PROSES UPDATE --}}

                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Campaign</label>
                            <input type="text" name="judul" class="form-control" value="{{ $donasi->judul }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Target Dana (Rp)</label>
                                <input type="number" name="target_dana" class="form-control"
                                    value="{{ (int) $donasi->target_dana }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Penyelenggara</label>
                                <input type="text" name="penyelenggara" class="form-control"
                                    value="{{ $donasi->penyelenggara }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gambar Saat Ini</label>
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $donasi->gambar) }}" width="150"
                                    class="img-thumbnail rounded">
                            </div>
                            <label class="form-label fw-bold">Ganti Gambar (Biarkan kosong jika tidak ingin
                                mengubah)</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="5" required>{{ $donasi->deskripsi }}</textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Simpan Perubahan</button>
                            <a href="{{ route('admin.home') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
