<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableOrderItem extends Model
{
    protected $fillable = [
        'table_order_id',
        'menu_id',
        'qty',
        'price',
        'cost_price',
        'subtotal',
        'status',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function tableOrder()
    {
        return $this->belongsTo(TableOrder::class);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isServed()
    {
        return $this->status === 'served';
    }
}
