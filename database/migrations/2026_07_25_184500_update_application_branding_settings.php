<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('settings')) {
            return;
        }

        $legacyCompanyName = base64_decode('2KfZhNiv2KfYptmG2YjZhg==');

        DB::table('settings')
            ->where('key', 'company_name')
            ->where('value', $legacyCompanyName)
            ->update(['value' => 'المشترك']);

        if (! DB::table('settings')->where('key', 'company_name_en')->exists()) {
            DB::table('settings')->insert([
                'key' => 'company_name_en',
                'value' => 'Sharing',
                'group' => 'general',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (['settings.all', 'setting.company_name', 'setting.company_name_en'] as $cacheKey) {
            \Illuminate\Support\Facades\Cache::forget($cacheKey);
        }
    }

    public function down(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('settings')) {
            return;
        }

        DB::table('settings')->where('key', 'company_name_en')->delete();
    }
};
