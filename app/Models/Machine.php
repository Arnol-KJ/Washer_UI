<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'espid',
        'name',
        'pi_id',
        'store_id',
        'type',
        'esp_status'
    ];

    /**
     * Get all of the store for the Machine
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function store(): HasMany
    {
        return $this->hasMany(Store::class);
    }
    public function pi(){
        return $this->belongsTo(Pi::class);
    }
    /**
     * Get all of the receipt for the Machine
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class, 'espid', 'espid');
    }

    /**
     * Get all of the machineSession for the Machine
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(MachineSession::class);
    }
}
