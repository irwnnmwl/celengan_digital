<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function store(Request $request, Tabungan $tabungan)
    {
        // Validasi
        $request->validate([
            'jenis' => 'required|in:setor,tarik',
            'jumlah' => 'required|numeric|min:1',
            'catatan' => 'nullable|string',
        ]);

        // Cek jika jenis tarik dan saldo tidak cukup
        if ($request->jenis == 'tarik' && $tabungan->terkumpul < $request->jumlah) {
            return back()->with('error', 'Saldo tidak mencukupi untuk tarik!');
        }

        // Hitung saldo baru
        if ($request->jenis == 'setor') {
            $saldoBaru = $tabungan->terkumpul + $request->jumlah;
        } else {
            $saldoBaru = $tabungan->terkumpul - $request->jumlah;
        }

        // Simpan transaksi
        Transaksi::create([
            'tabungan_id' => $tabungan->id,
            'jenis' => $request->jenis,
            'jumlah' => $request->jumlah,
            'catatan' => $request->catatan,
        ]);

        // Update saldo tabungan
        $tabungan->update([
            'terkumpul' => $saldoBaru
        ]);

        return redirect()->route('tabungan.show', $tabungan->id)
            ->with('success', 'Transaksi berhasil! Saldo terkini: Rp ' . number_format($saldoBaru, 0, ',', '.'));
    }
}