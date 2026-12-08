<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['user_id', 'jenis', 'judul', 'info'];

    public function waktuLabel(): string
    {
        if ($this->created_at->isToday()) {
            return 'Hari ini';
        }

        if ($this->created_at->isYesterday()) {
            return 'Kemarin';
        }

        return $this->created_at->diffForHumans();
    }
}
