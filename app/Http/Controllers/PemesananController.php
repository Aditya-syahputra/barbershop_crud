<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\TukangPangkas;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'layanan', 'tukang'])->get();
        return view('pemesanan.index', compact('pemesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $layanan = Layanan::all();
        $tukang = TukangPangkas::all();

        return view('pemesanan.create', compact('pelanggan', 'layanan', 'tukang'));
    }

    public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'nama_pelanggan' => 'required|string|max:255',
        'no_hp' => 'required|string|max:15', // ✅ tambahkan validasi no_hp
        'id_layanan' => 'required|exists:layanan,id_layanan',
        'id_tukang' => 'required|exists:tukang_pangkas,id_tukang',
        'tanggal_pesan' => 'required|date',
        'jam_pesan' => 'required',
        'status' => 'required|string|max:50',
        'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Simpan pelanggan baru
    $pelanggan = Pelanggan::create([
        'nama_pelanggan' => $request->nama_pelanggan,
        'no_hp' => $request->no_hp // ✅ isi no_hp
    ]);

    // Simpan pemesanan
    Pemesanan::create([
        'id_pelanggan' => $pelanggan->id_pelanggan,
        'id_layanan' => $request->id_layanan,
        'id_tukang' => $request->id_tukang,
        'tanggal_pesan' => $request->tanggal_pesan,
        'jam_pesan' => $request->jam_pesan,
        'status' => 'Menunggu',
        'bukti_pembayaran' => $request->hasFile('bukti_pembayaran')
            ? $request->file('bukti_pembayaran')->store('bukti', 'public')
            : null
    ]);

    return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dikirim!');
}


    public function edit($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pelanggan = Pelanggan::all();
        $layanan = Layanan::all();
        $tukang = TukangPangkas::all();

        return view('pemesanan.edit', compact('pemesanan', 'pelanggan', 'layanan', 'tukang'));
    }

    public function update(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $request->validate([
            'id_layanan' => 'required|exists:layanan,id_layanan',
            'id_tukang' => 'required|exists:tukang_pangkas,id_tukang',
            'tanggal_pesan' => 'required|date',
            'jam_pesan' => 'required',
            'status' => 'required|string|max:50',
        ]);

        $pemesanan->update($request->only([
            'id_layanan', 'id_tukang', 'tanggal_pesan', 'jam_pesan', 'status'
        ]));

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Pemesanan::destroy($id);
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }

    public function formPelanggan()
    {
        $layanan = Layanan::all();
        $tukang = TukangPangkas::all();

        return view('pemesanan.form_pelanggan', compact('layanan', 'tukang'));
    }

    public function simpanPelanggan(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'id_layanan' => 'required|exists:layanan,id_layanan',
            'id_tukang' => 'required|exists:tukang_pangkas,id_tukang',
            'tanggal_pesan' => 'required|date',
            'jam_pesan' => 'required',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png|max:2048'
        ]);
    
        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan
        ]);
    
        $bukti = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $bukti = $request->file('bukti_pembayaran')->store('bukti', 'public');
        }
    
        Pemesanan::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'id_layanan' => $request->id_layanan,
            'id_tukang' => $request->id_tukang,
            'tanggal_pesan' => $request->tanggal_pesan,
            'jam_pesan' => $request->jam_pesan,
            'status' => 'Menunggu',
            'bukti_pembayaran' => $bukti
        ]);
    
        return redirect('/')->with('success', 'Pemesanan berhasil dikirim!');
    }

    public function daftarPemesanan()
{
    $pemesanan = Pemesanan::with('pelanggan')
        ->orderBy('tanggal_pesan')
        ->orderBy('jam_pesan')
        ->get();

    return view('pemesanan.daftar_pemesanan', compact('pemesanan'));
}
    
}
