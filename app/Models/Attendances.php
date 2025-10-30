<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendances extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable=['member_id', 'check_in','check_out'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
