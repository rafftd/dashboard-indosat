<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    // Tampilkan semua link
    public function index()
    {
        $links = Link::all();
        return view('links.index', compact('links'));
    }

    // Simpan link baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'url' => 'required|url',
        ]);

        Link::create($request->all());
        return redirect()->back()->with('success', 'Link berhasil ditambahkan!');
    }

    // Hapus link
    public function destroy(Link $link)
    {
        $link->delete();
        return redirect()->back()->with('success', 'Link berhasil dihapus!');
    }
}

