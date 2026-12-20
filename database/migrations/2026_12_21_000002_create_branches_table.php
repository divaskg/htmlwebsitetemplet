<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('map_embed')->nullable();
            $table->boolean('is_head_office')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('branch_routing_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('state')->nullable();
            $table->string('pin_prefix', 6)->nullable();
            $table->unsignedSmallInteger('priority')->default(0);
            $table->timestamps();

            $table->index(['pin_prefix', 'priority']);
            $table->index(['state', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_routing_rules');
        Schema::dropIfExists('branches');
    }
};
