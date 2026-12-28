<?php

namespace App\Models;

use App\Models\Concerns\HasSiteOrder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasSiteOrder;

    public const CATEGORIES = [
        'villa' => 'ویلایی و مسکونی',
        'office' => 'اداری و تجاری',
        'reno' => 'بازسازی و نوسازی',
    ];

    protected $fillable = ['title', 'category_label', 'category', 'image', 'alt', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];
}
