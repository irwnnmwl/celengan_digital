@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>📊 Detail Tabungan</h5>
                    <div>
                        <a href="{{ route('tabungan.edit', $tabungan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('tabungan.pdf', $tabungan->id) }}" class="btn btn-secondary btn-sm" target="_blank">PDF</a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Detail Tabungan -->
                    <table class="table table-bordered">
                        <tr><th>Nama Tabungan</th><td>{{ $tabungan->nama_tabungan }}</td></tr>
                        <tr><th>Target</th><td>Rp {{ number_format($tabungan->target, 0, ',', '.') }}</td></tr>
                        <tr><th>Terkumpul</th><td>Rp {{ number_format($tabungan->terkumpul, 0, ',', '.') }}</td></tr>
                        <tr><th>Target Tanggal</th><td>{{ $tabungan->target_tanggal ?? '-' }}</td></tr>
                        <tr><th>Catatan</th><td>{{ $tabungan->catatan ?? '-' }}</td></tr>
                        <tr>
                            <th>Progress</th>
                            <td>
                                <div class="progress" style="height: 30px;">
                                    <div class="progress-bar bg-{{ $tabungan->warna_progress }} progress-bar-striped" 
                                         role="progressbar" 
                                         style="width: {{ $tabungan->progress }}%;" 
                                         aria-valuenow="{{ $tabungan->progress }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        {{ $tabungan->progress }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <!-- FORM SETOR / TARIK -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">🔺 Setor</h6>
                                    <form action="{{ route('transaksi.store', $tabungan->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jenis" value="setor">
                                        <div class="mb-2">
                                            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah setor (Rp)" required>
                                        </div>
                                        <div class="mb-2">
                                            <input type="text" name="catatan" class="form-control" placeholder="Catatan (opsional)">
                                        </div>
                                        <button type="submit" class="btn btn-success w-100">Setor</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">🔻 Tarik</h6>
                                    <form action="{{ route('transaksi.store', $tabungan->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jenis" value="tarik">
                                        <div class="mb-2">
                                            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah tarik (Rp)" required>
                                        </div>
                                        <div class="mb-2">
                                            <input type="text" name="catatan" class="form-control" placeholder="Catatan (opsional)">
                                        </div>
                                        <button type="submit" class="btn btn-danger w-100">Tarik</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIWAYAT TRANSAKSI -->
                    <div class="mt-4">
                        <h6>📋 Riwayat Transaksi</h6>
                        @if($tabungan->transaksis->count() > 0)
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Jenis</th>
                                        <th>Jumlah</th>
                                        <th>Catatan</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tabungan->transaksis as $key => $trx)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if($trx->jenis == 'setor')
                                                <span class="badge bg-success">Setor</span>
                                            @else
                                                <span class="badge bg-danger">Tarik</span>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                                        <td>{{ $trx->catatan ?? '-' }}</td>
                                        <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">Belum ada transaksi.</p>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('tabungan.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                        <form action="{{ route('tabungan.destroy', $tabungan->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus tabungan ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection