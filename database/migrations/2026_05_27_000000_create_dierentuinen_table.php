<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dierentuinen', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->string('locatie')->nullable();
            $table->timestamps();
        });
        // Voeg dierentuin_id toe aan verblijfs
        Schema::table('verblijfs', function (Blueprint $table) {
            $table->unsignedBigInteger('dierentuin_id')->nullable()->after('id');
            $table->foreign('dierentuin_id')->references('id')->on('dierentuinen')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('verblijfs', function (Blueprint $table) {
            $table->dropForeign(['dierentuin_id']);
            $table->dropColumn('dierentuin_id');
        });
        Schema::dropIfExists('dierentuinen');
    }
};
