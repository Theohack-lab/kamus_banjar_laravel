<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\Request;

class KamusController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = (string) $request->query('kategori');

        $kata = Word::query()
            ->when($q !== '', fn ($s) => $s->where(function ($w) use ($q) {
                $w->where('indonesia', 'like', "%{$q}%")
                    ->orWhere('banjar_kuala', 'like', "%{$q}%")
                    ->orWhere('banjar_hulu', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', fn ($s) => $s->where('kategori', $kategori))
            ->orderBy('indonesia')
            ->paginate(15)
            ->withQueryString();

        $daftarKategori = Word::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('kamus', compact('kata', 'q', 'kategori', 'daftarKategori'));
    }
}
