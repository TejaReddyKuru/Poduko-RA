<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $attribute) {
            $attribute->string('google_id')->nullable()->after('email');
            $attribute->text('google_token')->nullable()->after('google_id');
            $attribute->text('google_refresh_token')->nullable()->after('google_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $attribute) {
            $attribute->dropColumn(['google_id', 'google_token', 'google_refresh_token']);
        });
    }
};
