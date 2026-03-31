<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('filament-menu-builder.tables.items', 'menu_builder_items'), function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('menu_id')
                ->constrained(config('filament-menu-builder.tables.menus', 'menu_builder_menus'))
                ->cascadeOnDelete();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained(config('filament-menu-builder.tables.items', 'menu_builder_items'))
                ->nullOnDelete();
            $table->json('title')->nullable();
            $table->json('subtitle')->nullable();
            $table->string('type');
            $table->string('display_mode')->nullable();
            $table->string('target_type')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('target_route')->nullable();
            $table->text('target_url')->nullable();
            $table->string('query_key')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedTinyInteger('depth')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_clickable')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->string('icon')->nullable();
            $table->string('css_class')->nullable();
            $table->json('badge')->nullable();
            $table->json('visibility')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['menu_id', 'parent_id', 'sort_order']);
            $table->index(['type', 'display_mode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('filament-menu-builder.tables.items', 'menu_builder_items'));
    }
};
