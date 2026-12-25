<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        foreach (DB::table('posts')->orderBy('id')->get(['id', 'title']) as $post) {
            $base = $slug = Str::slug($post->title) ?: 'post';

            for ($number = 2; DB::table('posts')->where('slug', $slug)->exists(); $number++) {
                $slug = "{$base}-{$number}";
            }

            DB::table('posts')->where('id', $post->id)->update(['slug' => $slug]);
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
