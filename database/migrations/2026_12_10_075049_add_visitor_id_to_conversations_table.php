<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Khách hàng có tài khoản không còn bắt buộc
            $table->foreignId('customer_id')
                ->nullable()
                ->change();

            // Khách truy cập ẩn danh
            $table->foreignId('visitor_id')
                ->nullable()
                ->after('customer_id')
                ->constrained('visitors')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('visitor_id');
        });

        // Không ép customer_id NOT NULL trở lại vì
        // có thể đã phát sinh các cuộc hội thoại visitor.
    }
};
