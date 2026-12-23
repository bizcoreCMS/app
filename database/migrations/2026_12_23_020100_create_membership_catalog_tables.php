<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedInteger('monthly_price_cents');
            $table->unsignedInteger('yearly_price_cents')->nullable();
            $table->unsignedInteger('assistant_allowance_mb');
            $table->unsignedInteger('storage_gb');
            $table->unsignedSmallInteger('team_seats');
            $table->boolean('white_label')->default(false);
            $table->string('support_level');
            $table->boolean('paid_app_downloads')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('membership_add_ons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('category');
            $table->string('name');
            $table->unsignedInteger('quantity');
            $table->string('unit');
            $table->unsignedInteger('monthly_price_cents');
            $table->unsignedInteger('yearly_price_cents');
            $table->string('minimum_plan_code')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category', 'is_approved', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_add_ons');
        Schema::dropIfExists('membership_plans');
    }
};
