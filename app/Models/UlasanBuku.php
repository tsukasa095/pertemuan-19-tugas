<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanBuku extends Model
{
    protected $fillable = ['nama_pembaca', 'link_referensi', 'ulasan'];
}
