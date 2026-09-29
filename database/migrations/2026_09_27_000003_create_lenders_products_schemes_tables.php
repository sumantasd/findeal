<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('lenders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->string('type')->default('Bank'); // Bank, NBFC, Fintech
            $table->decimal('min_interest_rate', 5, 2)->default(10.50);
            $table->decimal('max_interest_rate', 5, 2)->default(24.00);
            $table->integer('min_tenure_months')->default(12);
            $table->integer('max_tenure_months')->default(60);
            $table->decimal('processing_fee_pct', 4, 2)->default(1.00);
            $table->decimal('min_loan_amount', 12, 2)->default(50000);
            $table->decimal('max_loan_amount', 12, 2)->default(5000000);
            $table->decimal('rating', 3, 1)->default(4.5);
            $table->boolean('is_active')->default(true);
            $table->json('features')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('loan_categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->decimal('min_amount', 12, 2)->default(25000);
            $table->decimal('max_amount', 12, 2)->default(10000000);
            $table->decimal('min_rate', 5, 2)->default(8.50);
            $table->decimal('max_rate', 5, 2)->default(24.00);
            $table->integer('min_tenure')->default(12);
            $table->integer('max_tenure')->default(84);
            $table->string('processing_fee')->default('Up to 2.5%');
            $table->text('eligibility_criteria')->nullable();
            $table->text('required_documents')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('loan_schemes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('loan_products')->onDelete('cascade');
            $table->foreignId('lender_id')->constrained('lenders')->onDelete('cascade');
            $table->string('scheme_name');
            $table->decimal('interest_rate', 5, 2);
            $table->integer('min_cibil_score')->default(650);
            $table->decimal('min_income', 12, 2)->default(25000);
            $table->string('processing_fee_text')->nullable();
            $table->string('tenure_options')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_schemes');
        Schema::dropIfExists('loan_products');
        Schema::dropIfExists('lenders');
        Schema::dropIfExists('loan_categories');
    }
};
