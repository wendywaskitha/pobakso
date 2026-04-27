<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrinterSetting extends Model
{
    protected $fillable = [
        'printer_name',
        'connection_type',
        'printer_address',
        'paper_width',
        'header_text',
        'footer_text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'paper_width' => 'integer',
    ];}
