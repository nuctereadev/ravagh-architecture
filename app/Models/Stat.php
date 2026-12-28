<?php

namespace App\Models;

use App\Models\Concerns\HasSiteOrder;
use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use HasSiteOrder;

    protected $fillable = ['value', 'label', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];
}
