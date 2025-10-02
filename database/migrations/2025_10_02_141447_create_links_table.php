<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('links', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Judul/nama link
        $table->string('url');   // URL link
        $table->string('activity_number')->nullable(); // Nomor kegiatan
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
