<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'hero_title', 'hero_subtitle', 'section_overview',
        'section_eligibility', 'section_documents', 'section_faqs',
        'meta_title', 'meta_description', 'meta_keywords'
    ];

    public function product()
    {
        return $this->belongsTo(LoanProduct::class, 'product_id');
    }
}
