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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('signed_filename')->nullable();
            $table->integer('file_size'); // in bytes
            $table->enum('status', ['pending', 'signed', 'failed'])->default('pending');
            $table->string('bsre_doc_id')->nullable()->comment('ID dokumen dari BSRE');
            
            // Signature Position Defaults
            $table->integer('signature_page')->default(1);
            $table->decimal('signature_x', 10, 2)->default(0);
            $table->decimal('signature_y', 10, 2)->default(0);
            $table->decimal('signature_width', 10, 2)->default(150);
            $table->decimal('signature_height', 10, 2)->default(60);
            
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
