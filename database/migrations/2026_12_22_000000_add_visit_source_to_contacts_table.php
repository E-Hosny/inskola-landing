<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * First-touch visit source of each contact lead: campaign parameters, ad click
 * ids and the external referrer (or "direct"). All nullable: older contacts
 * and leads saved before this migration stay NULL.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'utm_source' => 150,
        'utm_medium' => 150,
        'utm_campaign' => 150,
        'utm_term' => 150,
        'utm_content' => 150,
        'gclid' => 255,
        'fbclid' => 255,
        'ttclid' => 255,
        'referrer' => 500,
    ];

    public function up(): void
    {
        $missing = array_filter(
            self::COLUMNS,
            fn ($length, $column) => ! Schema::hasColumn('contacts', $column),
            ARRAY_FILTER_USE_BOTH
        );

        if ($missing === []) {
            return;
        }

        Schema::table('contacts', function (Blueprint $table) use ($missing) {
            $after = 'form_page';
            foreach ($missing as $column => $length) {
                $table->string($column, $length)->nullable()->after($after);
                $after = $column;
            }
        });
    }

    public function down(): void
    {
        $existing = array_values(array_filter(
            array_keys(self::COLUMNS),
            fn ($column) => Schema::hasColumn('contacts', $column)
        ));

        if ($existing !== []) {
            Schema::table('contacts', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }
};
