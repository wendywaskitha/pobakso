<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableOrder extends Model
{
    protected $fillable = [
        'table_id',
        'status',
        'total',
        'paid',
        'change',
        'user_id',
    ];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function items()
    {
        return $this->hasMany(TableOrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pendingItems()
    {
        return $this->items()->where('status', 'pending');
    }

    public function servedItems()
    {
        return $this->items()->where('status', 'served');
    }
}
