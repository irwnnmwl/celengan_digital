@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Tambah Tabungan Baru</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('tabungan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_tabungan" class="form-label">Nama Tabungan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_tabungan') is-invalid @enderror" 
                                   id="nama_tabungan" name="nama_tabungan" value="{{ old('nama_tabungan') }}" 
                                   placeholder="Misal: Liburan ke Bali" required>
                            @error('nama_tabungan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="target" class="form-label">Target (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('target') is-invalid @enderror" 
                                       id="target" name="target" value="{{ old('target') }}" 
                                       placeholder="1000000" required>
                                @error('target')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="terkumpul" class="form-label">Terkumpul (Rp)</label>
                                <input type="number" class="form-control @error('terkumpul') is-invalid @enderror" 
                                       id="terkumpul" name="terkumpul" value="{{ old('terkumpul', 0) }}" 
                                       placeholder="0">
                                @error('terkumpul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="target_tanggal" class="form-label">Target Tanggal</label>
                            <input type="date" class="form-control @error('target_tanggal') is-invalid @enderror" 
                                   id="target_tanggal" name="target_tanggal" value="{{ old('target_tanggal') }}">
                            @error('target_tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="3" 
                                      placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tabungan.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Tabungan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection