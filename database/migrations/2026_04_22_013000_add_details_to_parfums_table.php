<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parfums', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('brand')->after('name');
            $table->string('category')->after('brand');
            $table->decimal('price', 12, 2)->after('category');
            $table->unsignedInteger('stock')->default(0)->after('price');
            $table->text('description')->nullable()->after('stock');
        });
    }

    public function down(): void
    {
        Schema::table('parfums', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'brand',
                'category',
                'price',
                'stock',
                'description',
            ]);
        });
    }
};
