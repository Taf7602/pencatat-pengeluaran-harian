<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('keterangan'); $table->enum('jenis',['pemasukan','pengeluaran']);
            $table->string('kategori',100); $table->decimal('jumlah',14,2); $table->date('tanggal'); $table->timestamps();
            $table->index(['user_id','tanggal']);
        });
    }
    public function down(): void { Schema::dropIfExists('transactions'); }
};
