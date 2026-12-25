<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->string('name')->default('Iveta Lazdina');
            $table->string('intro')->nullable();
            $table->string('cover_tone')->default('dark');
            $table->string('accent_color', 7)->default('#231f20');
            $table->string('contact_email')->default('info@yvettaphoto.com');
            $table->json('links')->nullable();
            $table->text('footer')->nullable();
            $table->text('search_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['name', 'intro', 'cover_tone', 'accent_color', 'contact_email', 'links', 'footer', 'search_description']);
        });
    }
};
