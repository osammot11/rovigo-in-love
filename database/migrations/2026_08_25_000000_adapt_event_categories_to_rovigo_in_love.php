<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const CATEGORIES = [
        '21k' => ['old' => '21KM Competitiva', 'name' => 'Brooks Half Marathon 21K'],
        '10k' => ['old' => '10KM non Competitiva', 'name' => 'Relay in Love'],
        '5k' => ['old' => '5KM Passeggiata', 'name' => 'City Run 5/10K'],
    ];

    public function up(): void
    {
        foreach (self::CATEGORIES as $code => $category) {
            DB::table('tickets')->where('route_choice', $category['old'])->update(['route_choice' => $category['name']]);
            DB::table('event_categories')->where('code', $code)->update(['name' => $category['name'], 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach (self::CATEGORIES as $code => $category) {
            DB::table('tickets')->where('route_choice', $category['name'])->update(['route_choice' => $category['old']]);
            DB::table('event_categories')->where('code', $code)->update(['name' => $category['old'], 'updated_at' => now()]);
        }
    }
};
