<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MvpRaceState extends Model
{
    use HasFactory;

    protected $table = 'mvp_race_states';
    protected $primaryKey = 'race_key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'race_key',
        'leader_player_id',
    ];
}
