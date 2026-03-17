<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_color',
        'subtitle',
        'subtitle_color',
        'description',
        'button_text',
        'button_bg_color',
        'button_text_color',
        'button_link',
        'image_path',
        'bg_type',
        'bg_color',
        'bg_color_solid',
        'position',
        'price',
        'original_price',
        'discount_tag',
        'is_active',
    ];
}
