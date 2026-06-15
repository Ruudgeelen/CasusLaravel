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
        Schema::create('dierens', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->text('diersoort');
            $table->date('geboortedatum');
            $table->text('geslacht');
            $table->foreignId('verblijf_id')->constrained('verblijven');
            $table->text('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dierens');
    }
};
