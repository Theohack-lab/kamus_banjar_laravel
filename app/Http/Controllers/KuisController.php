<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\QuizResult;
use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KuisController extends Controller
{
    public const JUMLAH_SOAL = 10;

    public function index()
    {
        return view('kuis');
    }

    /** Buat soal pilihan ganda acak dari kamus. */
    public function soal(): JsonResponse
    {
        if (Word::count() < 4) {
            return response()->json([]);
        }

        $soal = [];

        foreach (Word::inRandomOrder()->limit(self::JUMLAH_SOAL)->get() as $kata) {
            $keBanjar = random_int(0, 1) === 1;
            $kolom = $keBanjar ? 'banjar_kuala' : 'indonesia';
            $benar = $kata->{$kolom};

            $pengecoh = Word::where('id', '!=', $kata->id)
                ->where($kolom, '!=', $benar)
                ->inRandomOrder()
                ->limit(12)
                ->pluck($kolom)
                ->unique()
                ->take(3)
                ->values();

            $opsi = $pengecoh->push($benar)->shuffle()->values();

            $soal[] = [
                'pertanyaan' => $keBanjar
                    ? "Apa padanan “{$kata->indonesia}” dalam bahasa Banjar?"
                    : "Apa arti “{$kata->banjar_kuala}” dalam bahasa Indonesia?",
                'opsi' => $opsi,
                'jawaban' => $opsi->search($benar, true),
                'contoh' => $kata->contoh_banjar
                    ? "{$kata->contoh_banjar} = {$kata->contoh_indonesia}"
                    : null,
            ];
        }

        return response()->json($soal);
    }

    public function simpan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'skor' => ['required', 'integer', 'min:0'],
            'total' => ['required', 'integer', 'min:1', 'gte:skor'],
        ]);

        QuizResult::create($data + ['user_id' => $request->user()->id]);

        Activity::create([
            'user_id' => $request->user()->id,
            'jenis' => 'kuis',
            'judul' => 'Menyelesaikan kuis',
            'info' => 'Skor '.(int) round($data['skor'] / $data['total'] * 100).'%',
        ]);

        return response()->json(['ok' => true]);
    }
}
