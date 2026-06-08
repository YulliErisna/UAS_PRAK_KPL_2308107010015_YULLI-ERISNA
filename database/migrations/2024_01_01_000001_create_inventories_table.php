<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel inventories untuk menyimpan data barang laboratorium.
     */
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name', 255)->comment('Nama barang/alat laboratorium');
            $table->unsignedInteger('quantity')->default(0)->comment('Jumlah unit barang');
            $table->string('category', 100)->comment('Kategori barang (misal: Elektronik, Alat Ukur, Furniture)');
            $table->string('location', 255)->comment('Lokasi penyimpanan barang');
            $table->enum('condition', ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Tidak Layak Pakai'])
                  ->default('Baik')
                  ->comment('Kondisi fisik barang');
            $table->string('serial_number', 100)->nullable()->unique()->comment('Nomor seri/kode inventaris unik');
            $table->date('purchase_date')->nullable()->comment('Tanggal pembelian barang');
            $table->text('description')->nullable()->comment('Keterangan tambahan mengenai barang');
            $table->timestamps();

            // Index untuk mempercepat query filter
            $table->index('category');
            $table->index('condition');
            $table->index('location');
            $table->index('item_name');
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus tabel inventories.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
