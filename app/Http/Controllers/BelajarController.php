<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BelajarController extends Controller
{
    public function index(Request $request)
    {
        $topik = Word::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $hafal = Word::whereIn('id', $this->idHafal($request))
            ->select('kategori', DB::raw('count(*) as n'))
            ->groupBy('kategori')
            ->pluck('n', 'kategori');

        return view('belajar.index', compact('topik', 'hafal'));
    }

    public function kartu(Request $request, string $kategori)
    {
        $kata = Word::where('kategori', $kategori)->orderBy('id')->get();

        abort_if($kata->isEmpty(), 404);

        $hafal = $this->idHafal($request)->flip();

        $kartu = $kata->map(fn ($w) => [
            'id' => $w->id,
            'indonesia' => $w->indonesia,
            'banjar' => $w->banjar_kuala,
            'contohBanjar' => $w->contoh_banjar,
            'contohIndonesia' => $w->contoh_indonesia,
            'hafal' => $hafal->has($w->id),
        ])->values();

        return view('belajar.kartu', compact('kategori', 'kartu'));
    }

    public function tandai(Request $request): JsonResponse
    {
        $data = $request->validate(['word_id' => ['required', 'integer', 'exists:words,id']]);

        $user = $request->user();
        $kata = Word::findOrFail($data['word_id']);

        $user->learnedWords()->syncWithoutDetaching([$kata->id]);

        $judul = "Mempelajari topik “{$kata->kategori}”";

        $sudahTercatat = Activity::where('user_id', $user->id)
            ->where('jenis', 'belajar')
            ->where('judul', $judul)
            ->whereDate('created_at', today())
            ->exists();

        if (! $sudahTercatat) {
            Activity::create([
                'user_id' => $user->id,
                'jenis' => 'belajar',
                'judul' => $judul,
                'info' => 'Kartu belajar',
            ]);
        }

        return response()->json(['dipelajari' => $user->learnedWords()->count()]);
    }

    private function idHafal(Request $request)
    {
        return DB::table('learned_words')
            ->where('user_id', $request->user()->id)
            ->pluck('word_id');
    }
}
