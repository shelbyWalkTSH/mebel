<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('subscribers', function (Blueprint $table) {
            if (!Schema::hasColumn('subscribers', 'email')) {
                $table->string('email')->unique()->after('id');
            }
            if (!Schema::hasColumn('subscribers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('email');
            }
            if (!Schema::hasColumn('subscribers', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('is_active');
            }
        });
    }

    public function down()
    {
        Schema::table('subscribers', function (Blueprint $table) {
            $table->dropColumn(['email', 'is_active', 'verified_at']);
        });
    }
};