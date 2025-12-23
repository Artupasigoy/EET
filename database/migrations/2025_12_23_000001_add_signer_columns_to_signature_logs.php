<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Menambahkan kolom untuk menyimpan detail penandatangan.
     */
    public function up(): void
    {
        Schema::table('signature_logs', function (Blueprint $table) {
            $table->string('signer_nik', 16)->nullable()->after('user_id');
            $table->string('signer_name')->nullable()->after('signer_nik');
            $table->timestamp('signed_at')->nullable()->after('signer_name');

            // Make action column nullable for backward compatibility
            $table->string('action')->nullable()->change();
            $table->string('status')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('signature_logs', function (Blueprint $table) {
            $table->dropColumn(['signer_nik', 'signer_name', 'signed_at']);
        });
    }
};
