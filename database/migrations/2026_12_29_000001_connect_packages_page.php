<?php

use App\Support\PackagesPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // source: which section or card of the page a row was copied from; null for the ones added later.
        Schema::table('package_categories', function (Blueprint $table) {
            $table->string('source')->nullable();
            $table->boolean('is_published')->default(true);
        });
        Schema::table('packages', function (Blueprint $table) {
            $table->string('source')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            // The number is the one on the card; every section starts from 1.
            $table->dropUnique('packages_number_unique');
        });

        // Rows from before were never shown on the site: kept, but hidden until someone publishes them.
        DB::table('package_categories')->update(['is_published' => false]);
        DB::table('packages')->update(['is_published' => false]);

        DB::transaction(fn () => PackagesPage::import());
    }

    public function down(): void
    {
        DB::table('packages')->whereNotNull('source')->delete();
        DB::table('package_categories')->whereNotNull('source')->delete();
        Schema::table('packages', fn (Blueprint $table) => $table->dropColumn(['source', 'is_published', 'is_featured']));
        Schema::table('package_categories', fn (Blueprint $table) => $table->dropColumn(['source', 'is_published']));
    }
};
