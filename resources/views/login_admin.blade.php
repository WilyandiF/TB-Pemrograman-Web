@extends('layout')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-lock"></i> Login Admin</h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('admin.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Masukkan Password Admin:</label>
                        <input type="password" name="password" class="form-control" required placeholder="***">
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Masuk</button>
                    <a href="/" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">Kembali ke Beranda</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection