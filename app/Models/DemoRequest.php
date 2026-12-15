<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'product_id', 'name', 'company', 'email', 'phone', 'country', 'message', 'status', 'contacted_at',
    ];

    protected function casts(): array
    {
        return ['contacted_at' => 'datetime'];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
