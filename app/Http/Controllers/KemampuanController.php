<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kemampuan;
use Illuminate\Support\Facades\Storage;

class KemampuanController extends Controller
{
   public function index()
{
    $kemampuans = Kemampuan::all();
    return view('kemampuan.index', compact('kemampuans'));
}


    public function create()
    {
        return view('kemampuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|string|max:50',
        ]);

        Kemampuan::create($request->all());

        return redirect()->route('kemampuan.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Kemampuan::findOrFail($id);
        return view('kemampuan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|string|max:50',
        ]);

        $item = Kemampuan::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('kemampuan.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Kemampuan::findOrFail($id);
        $item->delete();

        return redirect()->route('kemampuan.index')->with('success', 'Data berhasil dihapus');
    }
}
