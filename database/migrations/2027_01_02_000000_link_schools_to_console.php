<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('console_id', 64)->nullable()->unique(); // empty: only on the website
            $table->boolean('console_listed')->default(true);       // false once the console stops listing it
            $table->string('console_logo', 500)->nullable();        // the logo address last copied
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropUnique(['console_id']);
            $table->dropColumn(['console_id', 'console_listed', 'console_logo']);
        });
    }
};
