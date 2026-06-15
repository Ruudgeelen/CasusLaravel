<?php
// Lege migratie om de dierentuinen-tabel en kolom te verwijderen
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Verwijder dierentuin_id kolom uit verblijfs
        Schema::table('verblijfs', function (Blueprint $table) {
            if (Schema::hasColumn('verblijfs', 'dierentuin_id')) {
                $table->dropForeign(['dierentuin_id']);
                $table->dropColumn('dierentuin_id');
            }
        });
        // Verwijder dierentuinen tabel
        Schema::dropIfExists('dierentuinen');
    }

    public function down(): void
    {
        // Niet nodig
    }
};
