@extends('layout')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark border-start border-5 border-primary ps-3">Program Donasi</h3>
    @if($isAdmin)
        <a href="{{ route('donasi.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Campaign
        </a>
    @endif
</div>

{{-- DAFTAR CAMPAIGN --}}
<div class="row mb-5">
    @foreach ($donasis as $donasi)
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <img src="{{ asset('storage/' . $donasi->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <span class="badge bg-light text-primary mb-2">{{ $donasi->penyelenggara }}</span>
                <h5 class="card-title fw-bold text-truncate">{{ $donasi->judul }}</h5>
                <div class="progress my-3" style="height: 8px;">
                    @php $persen = ($donasi->dana_terkumpul / $donasi->target_dana) * 100; @endphp
                    <div class="progress-bar bg-primary" style="width: {{ $persen }}%"></div>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span>Terkumpul: <strong>Rp {{ number_format($donasi->dana_terkumpul, 0, ',', '.') }}</strong></span>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalDonasi{{ $donasi->id }}">Donasi Sekarang</button>
                    @if($isAdmin)
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('donasi.edit', $donasi->id) }}" class="btn btn-outline-secondary btn-sm flex-fill">Edit</a>
                        <form action="{{ route('donasi.destroy', $donasi->id) }}" method="POST" class="flex-fill">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DONASI --}}
    <div class="modal fade" id="modalDonasi{{ $donasi->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Kirim Donasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('donasi.bayar', $donasi->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Donatur</label>
                            <input type="text" name="nama_donatur" class="form-control" required placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nominal</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="nominal_donasi" class="form-control" min="1000" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success w-100 fw-bold">Kirim Donasi Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- TABEL RIWAYAT (HANYA MUNCUL DI MODE ADMIN) --}}
@if($isAdmin)
<hr>
<div class="card border-0 shadow-sm mt-5">
    <div class="card-header bg-dark text-white p-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2"></i> Daftar Donatur Terkini</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Nama Donatur</th>
                        <th>Campaign</th>
                        <th>Jumlah Donasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $row)
                    <tr>
                        <td class="small">{{ $row->created_at->format('d M Y, H:i') }}</td>
                        <td class="fw-bold">{{ $row->nama_donatur }}</td>
                        <td><span class="text-muted">{{ $row->donasi->judul ?? 'Campaign Dihapus' }}</span></td>
                        <td><span class="badge bg-success">Rp {{ number_format($row->nominal, 0, ',', '.') }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada donasi yang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection