<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->index(); // activation, monthly, semi_annual
            $table->unsignedInteger('price');
            $table->string('billing_cycle'); // one-time, / month, 6+1 months
            $table->unsignedInteger('speed_mbps');
            $table->string('speed_label');
            $table->string('validity');
            $table->boolean('is_popular')->default(false);
            $table->string('badge_text')->nullable();
            $table->string('cta_url')->default('https://axom.co.in/plans-packages/');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
