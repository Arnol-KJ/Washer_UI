<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'owner_phone'
    ];

    public function pis(){
       return $this->hasMany(Pi::class);
    }

    public function machines(){
        return $this->hasMany(Machine::class);
    }
    public function machine_sessions(){
        return $this->hasMany(MachineSession::class);
    }
    public function receipts(){
        return $this->hasMany(Receipt::class);
    }
}
