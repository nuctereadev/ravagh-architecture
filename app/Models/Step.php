<?php

namespace App\Models;

use App\Models\Concerns\HasSiteOrder;
use Illuminate\Database\Eloquent\Model;

class Step extends Model
{
    use HasSiteOrder;

    protected $fillable = ['title', 'icon', 'bg', 'number', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];
}
