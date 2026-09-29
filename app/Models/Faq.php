<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'question', 'answer', 'sort_order', 'is_active'];

    public function category()
    {
        return $this->belongsTo(LoanCategory::class, 'category_id');
    }
}
