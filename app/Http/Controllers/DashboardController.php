<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\QuizResult;
use App\Models\Word;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalKata = Word::count();
        $dipelajari = $user->learnedWords()->count();
        $progres = $totalKata > 0 ? (int) round($dipelajari / $totalKata * 100) : 0;

        $hasilKuis = QuizResult::where('user_id', $user->id)->get();
        $rataKuis = $hasilKuis->isEmpty()
            ? 0
            : (int) round($hasilKuis->avg(fn ($q) => $q->skor / max($q->total, 1) * 100));

        $terjemahan = Activity::where('user_id', $user->id)
            ->where('jenis', 'terjemah')
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();

        $statistik = [
            ['label' => 'Kata dipelajari', 'nilai' => $dipelajari, 'ket' => "dari {$totalKata} kata"],
            ['label' => 'Skor kuis', 'nilai' => $rataKuis.'%', 'ket' => 'rata-rata'],
            ['label' => 'Terjemahan', 'nilai' => $terjemahan, 'ket' => 'minggu ini'],
            ['label' => 'Hari beruntun', 'nilai' => $this->hariBeruntun($user->id), 'ket' => 'hari berturut-turut'],
        ];

        // Kata hari ini: berganti tiap hari, sama untuk semua pengguna
        $kataHariIni = $totalKata > 0
            ? Word::orderBy('id')->skip(abs(crc32(today()->toDateString())) % $totalKata)->first()
            : null;

        $aktivitas = Activity::where('user_id', $user->id)->latest()->take(3)->get();

        return view('dashboard', compact('user', 'statistik', 'progres', 'dipelajari', 'totalKata', 'kataHariIni', 'aktivitas'));
    }

    /** Jumlah hari berturut-turut (sampai hari ini/kemarin) yang ada aktivitasnya. */
    private function hariBeruntun(int $userId): int
    {
        $hari = Activity::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->pluck('created_at')
            ->map(fn ($tanggal) => $tanggal->toDateString())
            ->unique()
            ->values();

        $cek = now()->startOfDay();

        if (! $hari->contains($cek->toDateString())) {
            $cek = $cek->subDay();
        }

        $beruntun = 0;

        while ($hari->contains($cek->toDateString())) {
            $beruntun++;
            $cek = $cek->subDay();
        }

        return $beruntun;
    }
}
