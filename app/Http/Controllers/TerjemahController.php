<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Services\Penerjemah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TerjemahController extends Controller
{
    public function index()
    {
        return view('terjemah');
    }

    public function proses(Request $request, Penerjemah $penerjemah): JsonResponse
    {
        $data = $request->validate([
            'teks' => ['required', 'string', 'max:500'],
            'arah' => ['required', 'in:id-banjar,banjar-id'],
            'dialek' => ['required', 'in:kuala,hulu'],
        ]);

        $hasil = $penerjemah->terjemahkan($data['teks'], $data['arah'], $data['dialek']);

        Activity::create([
            'user_id' => $request->user()->id,
            'jenis' => 'terjemah',
            'judul' => 'Menerjemahkan kalimat',
            'info' => $data['dialek'] === 'hulu' ? 'Dialek Banjar Hulu' : 'Dialek Banjar Kuala',
        ]);

        return response()->json($hasil);
    }
}
