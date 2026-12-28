<?php

namespace App\Models;

use App\Models\Concerns\HasSiteOrder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasSiteOrder;

    protected $fillable = ['title', 'category', 'excerpt', 'body', 'image', 'alt', 'read_time', 'is_featured', 'sort_order', 'is_active'];

    protected $casts = ['is_featured' => 'boolean', 'sort_order' => 'integer', 'is_active' => 'boolean'];
}
