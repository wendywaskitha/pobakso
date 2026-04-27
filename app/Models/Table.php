<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = [
        'nomor_meja',
        'status',
    ];

    public function orders()
    {
        return $this->hasMany(TableOrder::class);
    }

    public function activeOrder()
    {
        return $this->hasOne(TableOrder::class)->where('status', 'active');
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }

    public function isOccupied()
    {
        return $this->status === 'occupied';
    }
}
