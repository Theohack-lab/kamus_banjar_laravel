<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Word extends Model
{
    protected $fillable = [
        'indonesia', 'banjar_kuala', 'banjar_hulu', 'kategori',
        'contoh_indonesia', 'contoh_banjar',
    ];

    /** Bentuk Banjar sesuai dialek; Hulu jatuh ke Kuala bila belum diisi. */
    public function banjar(string $dialek = 'kuala'): string
    {
        if ($dialek === 'hulu' && $this->banjar_hulu) {
            return $this->banjar_hulu;
        }

        return $this->banjar_kuala;
    }
}
