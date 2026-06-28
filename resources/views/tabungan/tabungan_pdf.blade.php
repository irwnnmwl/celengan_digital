<!DOCTYPE html>
<html>
<head>
    <title>CelenganDigital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
        }
        .header p {
            margin: 5px 0;
            font-size: 13px;
            color: #555;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table th {
            background: #f2f2f2;
            padding: 8px;
            border: 1px solid #000;
            text-align: left;
        }
        .table td {
            padding: 8px;
            border: 1px solid #000;
        }
        .table .label {
            font-weight: bold;
            width: 30%;
            background: #f9f9f9;
        }
        .progress-container {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .progress-bar {
            height: 25px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
        }
        .progress-fill {
            height: 100%;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
            transition: width 0.3s;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
        }
        .badge-success { background: #28a745; }
        .badge-danger { background: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Celengan Digital</h1>
        <p>Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>

    <!-- Detail Tabungan -->
    <table class="table">
        <tr><td class="label">Nama Tabungan</td><td>{{ $tabungan->nama_tabungan }}</td></tr>
        <tr><td class="label">Target</td><td>Rp {{ number_format($tabungan->target, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Terkumpul</td><td>Rp {{ number_format($tabungan->terkumpul, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Target Tanggal</td><td>{{ $tabungan->target_tanggal ?? '-' }}</td></tr>
        <tr><td class="label">Catatan</td><td>{{ $tabungan->catatan ?? '-' }}</td></tr>
    </table>

    <!-- Progress Bar -->
    <div class="progress-container">
        <p><strong>Progress Pencapaian:</strong> {{ $tabungan->progress }}%</p>
        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ $tabungan->progress }}%; 
                background: {{ $tabungan->progress >= 80 ? '#28a745' : ($tabungan->progress >= 50 ? '#ffc107' : '#dc3545') }};">
                {{ $tabungan->progress }}%
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <h4 style="margin-top: 25px;">📋 Riwayat Transaksi</h4>
    @if($tabungan->transaksis->count() > 0)
        <table class="table">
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
                            <span class="badge badge-success">Setor</span>
                        @else
                            <span class="badge badge-danger">Tarik</span>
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
        <p style="color: #888;">Belum ada transaksi.</p>
    @endif

    <div class="footer">
        <p>Dicetak oleh: {{ Auth::user()->name ?? 'Sistem' }}</p>
        <p>&copy; {{ date('Y') }} - Aplikasi Celengan Digital</p>
    </div>
</body>
</html>