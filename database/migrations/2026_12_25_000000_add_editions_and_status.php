<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('status', 20)->default('available')->after('kind'); // available | testing | soon
            $table->string('drawing', 20)->nullable()->after('status'); // the drawn example shown until there are screenshots
        });
        Schema::table('features', function (Blueprint $table) {
            $table->boolean('is_new')->default(false)->after('audiences');
        });
        Schema::table('schools', function (Blueprint $table) {
            $table->foreignId('desktop_product_id')->nullable()->after('product_id')->constrained('products')->nullOnDelete();
        });

        foreach (['portal' => 'portal', 'mobile' => 'parent', 'desktop' => 'exam'] as $kind => $drawing) {
            DB::table('products')->where('kind', $kind)->update(['drawing' => $drawing]);
        }
    }

    public function down(): void
    {
        Schema::table('schools', fn (Blueprint $table) => $table->dropConstrainedForeignId('desktop_product_id'));
        Schema::table('features', fn (Blueprint $table) => $table->dropColumn('is_new'));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['status', 'drawing']));
    }
};
