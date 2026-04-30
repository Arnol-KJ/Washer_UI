<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MachineSession extends Model
{
    use HasFactory;

    protected $table = 'machine_sessions';
    protected $fillable = [
        'espid',
        'started_at',
        'ended_at',
        'status',
        'store_id'

    ];

    public function machine(){
        return $this->belongsTo(Machine::class,'espid', 'espid');
    }
    public function store(){
        return $this->belongsTo(Store::class);
    }
}
