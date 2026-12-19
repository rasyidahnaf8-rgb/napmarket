<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel transactions untuk header transaksi penjualan.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('member_id')
                ->nullable()
                ->constrained('members')
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('transaction_date');
            $table->bigInteger('total_amount');
            $table->bigInteger('paid_amount');
            $table->bigInteger('change_amount');
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel transactions jika migrasi di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
