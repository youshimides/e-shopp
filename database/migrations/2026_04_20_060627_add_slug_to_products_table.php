<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->unique()->after('title');
            $table->string('page_title')->nullable()->after('description');
            $table->string('page_description')->nullable()->after('page_title');
            $table->string('keywords')->nullable()->after('page_description');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['slug', 'page_title', 'page_description', 'keywords']);
        });
    }
};