<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chains', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('slug', 40)->unique();
            $table->unsignedBigInteger('chain_id')->unique();
            $table->string('symbol', 16);
            $table->string('explorer_url');
            $table->string('rpc_url');
            $table->boolean('is_testnet')->default(false);
            $table->decimal('launch_fee', 12, 6)->default(0.05);
            $table->string('badge_color', 20)->default('#7C3AED');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chains');
    }
};
