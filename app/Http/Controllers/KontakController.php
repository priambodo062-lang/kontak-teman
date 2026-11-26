<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $query = Kontak::query()->latest();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        }

        $kontaks = $query->paginate(10)->withQueryString();

        return view('kontaks.index', [
            'kontaks' => $kontaks,
            'search' => $search,
            'totalKontak' => Kontak::count(),
        ]);
    }

    public function create()
    {
        return view('kontaks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'no_telepon' => 'required|max:20',
            'alamat' => 'required|max:150',
        ]);

        Kontak::create([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('kontaks.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Kontak $kontak)
    {
        return view('kontaks.edit', compact('kontak'));
    }

    public function update(Request $request, Kontak $kontak)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'no_telepon' => 'required|max:20',
            'alamat' => 'required|max:150',
        ]);

        $kontak->update([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('kontaks.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();

        return redirect()->route('kontaks.index')->with('success', 'Kontak berhasil dihapus.');
    }
}