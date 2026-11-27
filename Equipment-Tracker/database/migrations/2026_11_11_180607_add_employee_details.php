<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('user_acount', function (Blueprint $table) {
        $table->string('department')->nullable();
        $table->string('position')->nullable();
        $table->string('contact_number')->nullable();
        $table->integer('authority_level')->default(1);
    });
}

    public function down(): void
{
    Schema::table('user_acount', function (Blueprint $table) {
        $table->dropColumn([
            'department',
            'position',
            'contact_number',
            'authority_level',
        ]);
    });
}
};