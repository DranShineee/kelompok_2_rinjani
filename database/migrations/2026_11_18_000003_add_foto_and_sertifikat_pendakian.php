
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sesuaikan struktur tabel users
        if (
            Schema::hasColumn('users', 'name') &&
            !Schema::hasColumn('users', 'nama')
        ) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('name', 'nama');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'no_telepon')) {
                $table->string('no_telepon')->nullable();
            }

            if (!Schema::hasColumn('users', 'peran')) {
                $table->enum('peran', [
                    'admin',
                    'customer',
                    'guide',
                    'rental'
                ])->default('customer');
            }

            if (!Schema::hasColumn('users', 'foto')) {
                $table->string('foto')->nullable();
            }
        });

        // Tambahkan sertifikat pendakian pada pemandu
        if (!Schema::hasColumn('pemandu', 'path_sertifikat_pendakian')) {
            Schema::table('pemandu', function (Blueprint $table) {
                $table->string('path_sertifikat_pendakian')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('pemandu', function (Blueprint $table) {
            if (Schema::hasColumn('pemandu', 'path_sertifikat_pendakian')) {
                $table->dropColumn('path_sertifikat_pendakian');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }
};
