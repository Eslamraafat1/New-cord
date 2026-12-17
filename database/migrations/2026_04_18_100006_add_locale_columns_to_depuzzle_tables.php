<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('depuzzle_campaigns', function (Blueprint $table) {
            $table->string('name_en', 120)->nullable()->after('name');
            $table->string('name_ar', 120)->nullable()->after('name_en');
        });

        DB::table('depuzzle_campaigns')->get()->each(function ($row) {
            DB::table('depuzzle_campaigns')->where('id', $row->id)->update([
                'name_en' => $row->name,
                'name_ar' => $row->name,
            ]);
        });

        Schema::table('depuzzle_pieces', function (Blueprint $table) {
            $table->text('bonus_description_en')->nullable()->after('bonus_payload');
            $table->text('bonus_description_ar')->nullable()->after('bonus_description_en');
        });
    }

    public function down(): void
    {
        Schema::table('depuzzle_campaigns', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_ar']);
        });
        Schema::table('depuzzle_pieces', function (Blueprint $table) {
            $table->dropColumn(['bonus_description_en', 'bonus_description_ar']);
        });
    }
};
