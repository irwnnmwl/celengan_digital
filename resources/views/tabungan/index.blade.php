@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>🏦 Daftar Tabungan</h5>
                    <a href="{{ route('tabungan.create') }}" class="btn btn-primary btn-sm">+ Tambah Tabungan</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <table class="table table-bordered table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nama Tabungan</th>
                                <th>Target (Rp)</th>
                                <th>Terkumpul (Rp)</th>
                                <th>Progress</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tabungans as $key => $tabungan)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $tabungan->nama_tabungan }}</td>
                                <td>{{ number_format($tabungan->target, 0, ',', '.') }}</td>
                                <td>{{ number_format($tabungan->terkumpul, 0, ',', '.') }}</td>
                                <td>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-{{ $tabungan->warna_progress }} 
                                            progress-bar-striped progress-bar-animated" 
                                            role="progressbar" 
                                            style="width: {{ $tabungan->progress }}%;" 
                                            aria-valuenow="{{ $tabungan->progress }}" 
                                            aria-valuemin="0" 
                                            aria-valuemax="100">
                                            {{ $tabungan->progress }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('tabungan.show', $tabungan->id) }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="{{ route('tabungan.edit', $tabungan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('tabungan.destroy', $tabungan->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus tabungan ini?')">Hapus</button>
                                    </form>
                                    <a href="{{ route('tabungan.pdf', $tabungan->id) }}" class="btn btn-secondary btn-sm" target="_blank">PDF</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data tabungan. Yuk tambah!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection