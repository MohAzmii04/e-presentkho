<?php

namespace App\Http\Controllers;

use App\Models\Kantor;
use Illuminate\Http\Request;

class KantorController extends Controller
{
    public function index()
    {
        $kantors = Kantor::latest()->get();
        return view('admin.kantor.index', compact('kantors'));
    }

    public function create()
    {
        return view('admin.kantor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'alamat' => 'nullable|string',
        ]);

        Kantor::create($request->all());

        return redirect()->route('kantor.index')->with('success', 'Lokasi Kantor berhasil ditambahkan!');
    }

    public function show(Kantor $kantor)
    {
        return view('admin.kantor.show', compact('kantor'));
    }

    public function edit(Kantor $kantor)
    {
        return view('admin.kantor.edit', compact('kantor'));
    }

    public function update(Request $request, Kantor $kantor)
    {
        $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'alamat' => 'nullable|string',
        ]);

        $kantor->update($request->all());

        return redirect()->route('kantor.index')->with('success', 'Lokasi Kantor berhasil diperbarui!');
    }

    public function destroy(Kantor $kantor)
    {
        $kantor->delete();
        return redirect()->route('kantor.index')->with('success', 'Lokasi Kantor berhasil dihapus!');
    }
}
