<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('navigation_label')->nullable();
            $table->unsignedSmallInteger('navigation_order')->default(0);
            $table->boolean('show_in_navigation')->default(false);
            $table->boolean('is_legal')->default(false);
            $table->string('published_navigation_label')->nullable();
            $table->unsignedSmallInteger('published_navigation_order')->nullable();
            $table->boolean('published_show_in_navigation')->default(false);
            $table->string('draft_title');
            $table->string('draft_meta_title');
            $table->string('draft_meta_description', 320)->nullable();
            $table->longText('draft_content');
            $table->string('published_title')->nullable();
            $table->string('published_meta_title')->nullable();
            $table->string('published_meta_description', 320)->nullable();
            $table->longText('published_content')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('has_unpublished_changes')->default(true);
            $table->timestamp('legal_reviewed_at')->nullable();
            $table->foreignId('legal_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_pages');
    }
};
