<?php

namespace App\Models;

use App\Models\Concerns\HasSiteOrder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasSiteOrder;

    protected $fillable = ['name', 'role', 'initial', 'avatar_color', 'quote', 'duration', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];
}
