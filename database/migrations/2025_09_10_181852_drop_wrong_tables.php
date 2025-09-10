<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // DROP CHILD TABLES DULU!
        Schema::dropIfExists('order_items_table');       // ← child dari orders_table
        Schema::dropIfExists('financial_reports_table'); // ← child dari orders_table
        Schema::dropIfExists('orders_table');            // ← baru drop parent

        // Jika ada tabel lain yang salah, tambahkan di sini
    }

    public function down()
    {
        // Kosongkan — tidak perlu rollback
    }
};