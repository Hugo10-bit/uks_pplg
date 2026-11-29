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
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('obat_id')->constrained('obats')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('tanggal_kunjungan');
            $table->text('keluhan');
            $table->string('diagnosa', 255)->nullable();
            $table->text('tindakan')->nullable();
            $table->integer('jumlah_obat')->default(1);
            $table->string('keterangan_dosis', 100)->nullable();
            $table->enum('status', ['Istirahat di UKS', 'Kembali ke Kelas', 'Dirujuk', 'Pulang'])->default('Kembali ke Kelas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
