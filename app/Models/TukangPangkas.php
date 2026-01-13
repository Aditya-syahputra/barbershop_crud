<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TukangPangkas extends Model
{
    protected $table = 'tukang_pangkas';
    protected $primaryKey = 'id_tukang';
    protected $fillable = ['nama_tukang', 'no_hp', 'status', 'foto'];
    public $timestamps = false;
}
