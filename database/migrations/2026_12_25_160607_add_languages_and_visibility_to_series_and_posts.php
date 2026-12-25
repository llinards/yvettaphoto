<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('series', function (Blueprint $table) {
            $table->string('title_lv')->nullable()->after('title');
            $table->text('description_lv')->nullable()->after('description');
            $table->boolean('is_visible')->default(true);
            $table->text('search_description')->nullable();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('is_visible')->default(true);
            $table->text('search_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('series', function (Blueprint $table) {
            $table->dropColumn(['title_lv', 'description_lv', 'is_visible', 'search_description']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['is_visible', 'search_description']);
        });
    }
};
