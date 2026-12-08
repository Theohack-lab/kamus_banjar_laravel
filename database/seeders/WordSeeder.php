<?php

namespace Database\Seeders;

use App\Models\Word;
use Illuminate\Database\Seeder;

/**
 * Kosakata awal Indonesia -> Banjar (Kuala).
 * Format: [indonesia, banjar_kuala, kategori, contoh_indonesia?, contoh_banjar?]
 *
 * CATATAN: daftar ini hanya data awal. Mohon dicek/diperbaiki oleh penutur
 * Banjar. Kolom banjar_hulu sengaja dikosongkan sampai ada data dialek Hulu.
 */
class WordSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Sapaan
            ['selamat', 'salamat', 'Sapaan', 'Selamat datang.', 'Salamat datang.'],
            ['apa kabar', 'kayapa habar', 'Sapaan', 'Apa kabar, Bah?', 'Kayapa habar, Bah?'],
            ['kabar', 'habar', 'Sapaan'],
            ['terima kasih', 'tarima kasih', 'Sapaan', 'Terima kasih banyak.', 'Tarima kasih banyak.'],
            ['maaf', 'maaf', 'Sapaan'],
            ['tolong', 'tulung', 'Sapaan', 'Tolong ambilkan air.', 'Tulung ambilakan banyu.'],
            ['ya', 'inggih', 'Sapaan'],
            ['tidak', 'kada', 'Sapaan', 'Saya tidak tahu.', 'Ulun kada tahu.'],
            ['boleh', 'bulih', 'Sapaan'],
            ['bisa', 'kawa', 'Sapaan', 'Kamu bisa datang?', 'Ikam kawa datang?'],

            // Kata Ganti
            ['saya', 'ulun', 'Kata Ganti', 'Saya mau pulang.', 'Ulun handak bulik.'],
            ['kamu', 'ikam', 'Kata Ganti', 'Kamu mau ke mana?', 'Ikam handak ka mana?'],
            ['anda', 'pian', 'Kata Ganti'],
            ['dia', 'inya', 'Kata Ganti'],
            ['beliau', 'sidin', 'Kata Ganti'],
            ['kami', 'kami', 'Kata Ganti'],
            ['kita', 'kita', 'Kata Ganti'],

            // Kata Tanya
            ['siapa', 'sapa', 'Kata Tanya', 'Siapa namamu?', 'Sapa ngaran ikam?'],
            ['apa', 'apa', 'Kata Tanya'],
            ['mana', 'mana', 'Kata Tanya'],
            ['kenapa', 'kanapa', 'Kata Tanya'],
            ['bagaimana', 'kayapa', 'Kata Tanya', 'Bagaimana rasanya?', 'Kayapa rasanya?'],

            // Kata Kerja
            ['mau', 'handak', 'Kata Kerja', 'Saya mau makan.', 'Ulun handak makan.'],
            ['pergi', 'pigi', 'Kata Kerja'],
            ['pulang', 'bulik', 'Kata Kerja', 'Kapan kamu pulang?', 'Bila ikam bulik?'],
            ['datang', 'datang', 'Kata Kerja'],
            ['makan', 'makan', 'Kata Kerja'],
            ['minum', 'minum', 'Kata Kerja'],
            ['mandi', 'mandi', 'Kata Kerja'],
            ['kerja', 'gawi', 'Kata Kerja', 'Bapak sedang kerja.', 'Abah lagi gawi.'],
            ['beli', 'bali', 'Kata Kerja'],

            // Keluarga
            ['ayah', 'abah', 'Keluarga'],
            ['ibu', 'uma', 'Keluarga'],
            ['kakek', 'datu', 'Keluarga'],
            ['nenek', 'nini', 'Keluarga'],
            ['adik', 'ading', 'Keluarga'],
            ['anak', 'anak', 'Keluarga'],
            ['teman', 'kawan', 'Keluarga'],
            ['saudara', 'dingsanak', 'Keluarga'],
            ['suami', 'laki', 'Keluarga'],
            ['istri', 'bini', 'Keluarga'],
            ['nama', 'ngaran', 'Keluarga'],

            // Angka
            ['satu', 'asa', 'Angka'],
            ['dua', 'dua', 'Angka'],
            ['tiga', 'talu', 'Angka'],
            ['empat', 'ampat', 'Angka'],
            ['lima', 'lima', 'Angka'],
            ['enam', 'anam', 'Angka'],
            ['tujuh', 'pitu', 'Angka'],
            ['delapan', 'walu', 'Angka'],
            ['sembilan', 'sambilan', 'Angka'],
            ['sepuluh', 'sapuluh', 'Angka'],

            // Makanan
            ['nasi', 'nasi', 'Makanan'],
            ['ikan', 'iwak', 'Makanan'],
            ['ayam', 'hayam', 'Makanan'],
            ['air', 'banyu', 'Makanan', 'Saya mau minum air.', 'Ulun handak minum banyu.'],
            ['garam', 'uyah', 'Makanan'],
            ['gula', 'gula', 'Makanan'],
            ['sayur', 'sayur', 'Makanan'],
            ['kopi', 'kopi', 'Makanan'],
            ['teh', 'teh', 'Makanan'],
            ['kelapa', 'nyiur', 'Makanan'],
            ['ketupat', 'katupat', 'Makanan'],
            ['pisang', 'pisang', 'Makanan'],
            ['enak', 'inak', 'Makanan', 'Makanannya enak.', 'Makanannya inak.'],
            ['lapar', 'lapar', 'Makanan'],

            // Tempat
            ['rumah', 'rumah', 'Tempat'],
            ['sekolah', 'sakulah', 'Tempat'],
            ['pasar', 'pasar', 'Tempat'],
            ['sungai', 'sungai', 'Tempat'],
            ['perahu', 'jukung', 'Tempat'],
            ['jalan', 'jalan', 'Tempat'],
            ['di sini', 'dimari', 'Tempat'],
            ['di sana', 'ditu', 'Tempat'],

            // Waktu
            ['pagi', 'pagi', 'Waktu'],
            ['siang', 'siang', 'Waktu'],
            ['sore', 'sanja', 'Waktu'],
            ['malam', 'malam', 'Waktu'],
            ['hari ini', 'hari ini', 'Waktu'],
            ['besok', 'bisuk', 'Waktu'],
            ['kemarin', 'kamarin', 'Waktu'],
            ['sekarang', 'wayah ini', 'Waktu'],
            ['nanti', 'kaina', 'Waktu'],

            // Sifat
            ['besar', 'gadang', 'Sifat'],
            ['kecil', 'halus', 'Sifat'],
            ['cantik', 'bungas', 'Sifat'],
            ['banyak', 'banyak', 'Sifat'],
            ['sedikit', 'sadikit', 'Sifat'],
            ['mahal', 'larang', 'Sifat'],
            ['murah', 'murah', 'Sifat'],
            ['cepat', 'capat', 'Sifat'],
            ['panas', 'panas', 'Sifat'],
            ['sakit', 'sakit', 'Sifat'],
            ['senang', 'sanang', 'Sifat'],
            ['benar', 'bujur', 'Sifat'],

            // Penghubung
            ['ke', 'ka', 'Penghubung'],
            ['dari', 'dari', 'Penghubung'],
            ['di', 'di', 'Penghubung'],
            ['dan', 'wan', 'Penghubung'],
            ['dengan', 'wan', 'Penghubung'],
            ['yang', 'nang', 'Penghubung'],
            ['saja', 'haja', 'Penghubung'],
            ['sangat', 'banar', 'Penghubung'],
            ['uang', 'duit', 'Lainnya'],
        ];

        foreach ($data as $baris) {
            Word::updateOrCreate(
                ['indonesia' => $baris[0], 'kategori' => $baris[2]],
                [
                    'banjar_kuala' => $baris[1],
                    'contoh_indonesia' => $baris[3] ?? null,
                    'contoh_banjar' => $baris[4] ?? null,
                ]
            );
        }
    }
}
