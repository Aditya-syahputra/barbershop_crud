<?php
namespace App\Http\Controllers;

use App\Models\TukangPangkas;
use Illuminate\Http\Request;

class TukangPangkasController extends Controller
{
    public function index()
    {
        $tukang = TukangPangkas::all();
        return view('tukang_pangkas.index', compact('tukang'));
    }

    public function create()
    {
        return view('tukang_pangkas.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_tukang', 'public');
        }

        TukangPangkas::create($data);

        return redirect()->route('tukang_pangkas.index')->with('success', 'Tukang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tukang = TukangPangkas::findOrFail($id);
        return view('tukang_pangkas.edit', compact('tukang'));
    }

    public function update(Request $request, $id)
    {
        $tukang = TukangPangkas::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_tukang', 'public');
        }

        $tukang->update($data);

        return redirect()->route('tukang_pangkas.index')->with('success', 'Tukang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        TukangPangkas::destroy($id);
        return redirect()->route('tukang_pangkas.index')->with('success', 'Tukang berhasil dihapus.');
    }
}

