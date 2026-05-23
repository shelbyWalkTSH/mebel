<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'title')) {
                $table->string('title')->after('id');
            }
            if (!Schema::hasColumn('articles', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }
            if (!Schema::hasColumn('articles', 'excerpt')) {
                $table->string('excerpt')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('articles', 'content')) {
                $table->longText('content')->after('excerpt');
            }
            if (!Schema::hasColumn('articles', 'image')) {
                $table->string('image')->nullable()->after('content');
            }
            if (!Schema::hasColumn('articles', 'views')) {
                $table->integer('views')->default(0)->after('image');
            }
            if (!Schema::hasColumn('articles', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('views');
            }
            if (!Schema::hasColumn('articles', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_active');
            }
        });
    }

    public function down()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['title', 'slug', 'excerpt', 'content', 'image', 'views', 'is_active', 'published_at']);
        });
    }
};