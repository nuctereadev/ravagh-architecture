<?php

namespace App\Models;

use App\Models\Concerns\HasSiteOrder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSiteOrder;

    protected $fillable = ['icon', 'title', 'description', 'is_hot', 'sort_order', 'is_active'];

    protected $casts = ['is_hot' => 'boolean', 'sort_order' => 'integer', 'is_active' => 'boolean'];
}
