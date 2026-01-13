<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Layanan;
use App\Models\TukangPangkas;
use App\Models\Pelanggan;
use Barryvdh\DomPDF\Facade\Pdf;

class PemesananUserController extends Controller
{
    public function create()
    {
        $layanans = Layanan::all();
        $tukangs = TukangPangkas::all();
        return view('user.pesan', compact('layanans', 'tukangs'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_pelanggan'     => 'required|string|max:255',
        'no_hp'              => 'required|string|digits:12',
        'id_layanan'         => 'required|exists:layanan,id_layanan',
        'id_tukang'          => 'required|exists:tukang_pangkas,id_tukang',
        'tanggal_pesan'      => 'required|date|after_or_equal:today',
        'jam_pesan'          => 'required',
        'bukti_pembayaran'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ], [
        'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
        'no_hp.required'          => 'Nomor HP wajib diisi.',
        'no_hp.digits'            => 'Nomor HP harus 12 digit angka.',
        'id_layanan.required'     => 'Silakan pilih layanan.',
        'id_tukang.required'      => 'Silakan pilih capster.',
        'tanggal_pesan.required'  => 'Silakan pilih tanggal.',
        'tanggal_pesan.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
        'jam_pesan.required'      => 'Silakan pilih jam.',
        'bukti_pembayaran.mimes'  => 'Bukti pembayaran harus berupa JPG, JPEG, PNG, atau PDF.',
        'bukti_pembayaran.max'    => 'Ukuran bukti pembayaran maksimal 2MB.',
    ]);
    // Validasi jam operasional (Backend protection)
    $jamBuka = '09:30';
    $jamTutup = '20:30';
    $waktuPemesanan = date('H:i', strtotime($request->jam_pesan));

    if ($waktuPemesanan < $jamBuka || $waktuPemesanan > $jamTutup) {
        return back()
            ->withErrors(['jam_pesan' => 'Jam pemesanan harus antara 09:30 - 20:30.'])
            ->withInput();
    }
    // Simpan data pelanggan
    $pelanggan = Pelanggan::create([
        'nama_pelanggan' => $request->nama_pelanggan,
        'no_hp'          => $request->no_hp
    ]);

    // Upload bukti pembayaran jika ada
    $bukti = null;
    if ($request->hasFile('bukti_pembayaran')) {
        $bukti = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
    }

    // Simpan data pemesanan
    $pemesanan = Pemesanan::create([
        'id_pelanggan'      => $pelanggan->id_pelanggan,
        'id_layanan'        => $request->id_layanan,
        'id_tukang'         => $request->id_tukang,
        'tanggal_pesan'     => $request->tanggal_pesan,
        'jam_pesan'         => $request->jam_pesan,
        'status'            => 'Menunggu',
        'bukti_pembayaran'  => $bukti
    ]);

    return redirect()->route('pesan.create')->with([
        'success'   => 'Pemesanan berhasil dikirim!',
        'struk_id'  => $pemesanan->id_pemesanan
    ]);
}


    public function downloadStruk($id)
    {
        $pemesanan = Pemesanan::with(['layanan', 'tukang', 'pelanggan'])->findOrFail($id);
        $pdf = Pdf::loadView('user.struk', compact('pemesanan'));
        return $pdf->download('struk-pemesanan-' . $pemesanan->id_pemesanan . '.pdf');
    }
}
