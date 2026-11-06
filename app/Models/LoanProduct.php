<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanProduct extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'full_description',
        'min_amount', 'max_amount', 'min_rate', 'max_rate', 'min_tenure',
        'max_tenure', 'processing_fee', 'eligibility_criteria', 'required_documents',
        'features', 'is_featured', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(LoanCategory::class, 'category_id');
    }

    public function applications()
    {
        return $this->hasMany(LoanApplication::class, 'product_id');
    }

    public function schemes()
    {
        return $this->hasMany(LoanScheme::class, 'product_id');
    }

    public function productPage()
    {
        return $this->hasOne(ProductPage::class, 'product_id');
    }
}
