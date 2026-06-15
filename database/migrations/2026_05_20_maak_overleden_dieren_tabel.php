<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('overleden_dieren', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->string('diersoort');
            $table->date('geboortedatum')->nullable();
            $table->string('geslacht')->nullable();
            $table->string('status')->default('overleden');
            $table->unsignedBigInteger('verblijf_id')->nullable();
            $table->string('image')->nullable();
            $table->date('overlijdensdatum')->nullable();
            $table->text('opmerking')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overleden_dieren');
    }
};
