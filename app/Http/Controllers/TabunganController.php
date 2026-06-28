<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TabunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tabungans = Tabungan::latest()->get();
        return view('tabungan.index', compact('tabungans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tabungan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tabungan' => 'required|string|max:255',
            'target' => 'required|numeric|min:1',
            'terkumpul' => 'nullable|numeric|min:0',
            'target_tanggal' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        Tabungan::create([
            'nama_tabungan' => $request->nama_tabungan,
            'target' => $request->target,
            'terkumpul' => $request->terkumpul ?? 0,
            'target_tanggal' => $request->target_tanggal,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('tabungan.index')
            ->with('success', 'Tabungan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tabungan $tabungan)
    {
        return view('tabungan.show', compact('tabungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tabungan $tabungan)
    {
        return view('tabungan.edit', compact('tabungan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tabungan $tabungan)
    {
        $request->validate([
            'nama_tabungan' => 'required|string|max:255',
            'target' => 'required|numeric|min:1',
            'terkumpul' => 'nullable|numeric|min:0',
            'target_tanggal' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        $tabungan->update([
            'nama_tabungan' => $request->nama_tabungan,
            'target' => $request->target,
            'terkumpul' => $request->terkumpul ?? 0,
            'target_tanggal' => $request->target_tanggal,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('tabungan.index')
            ->with('success', 'Tabungan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tabungan $tabungan)
    {
        $tabungan->delete();

        return redirect()->route('tabungan.index')
            ->with('success', 'Tabungan berhasil dihapus!');
    }

    /**
     * Cetak PDF detail tabungan (FITUR UNIK +20)
     */
    public function cetakPdf($id)
    {
        $tabungan = Tabungan::with('transaksis')->findOrFail($id); // ← tambahkan with('transaksis')
        $tabungan = Tabungan::findOrFail($id);
        $pdf = Pdf::loadView('tabungan.tabungan_pdf', compact('tabungan'));
        $filename = 'Tabungan_' . str_replace('/', '-', $tabungan->nama_tabungan) . '.pdf';
        return $pdf->download($filename);
    }
}