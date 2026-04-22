<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parfums', function (Blueprint $table) {
            if (! Schema::hasColumn('parfums', 'image_source')) {
                $table->string('image_source')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('parfums', function (Blueprint $table) {
            if (Schema::hasColumn('parfums', 'image_source')) {
                $table->dropColumn('image_source');
            }
        });
    }
};
