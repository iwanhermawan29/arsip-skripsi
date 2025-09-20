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
        Schema::create('mails', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['in', 'out']);       // masuk atau keluar
            $table->string('no_surat')->unique();     // nomor surat
            $table->date('tgl_surat');                // tanggal surat
            $table->string('pengirim')->nullable();   // untuk surat masuk
            $table->string('penerima')->nullable();   // untuk surat keluar
            $table->string('perihal');                // judul / subjek
            $table->text('keterangan')->nullable();
            $table->string('file_path')->nullable();  // path lampiran
            $table->enum('status', [
                'draft',
                'submitted',
                'checked',
                'stored',
                'archived'
            ])->default('draft');
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mails');
    }
};
