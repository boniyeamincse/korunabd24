<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_media', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('global');
            $table->timestamps();
        });

        // Insert the default global record immediately
        \DB::table('system_media')->insert([
            'id' => 1,
            'name' => 'Global Library',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_media');
    }
};
