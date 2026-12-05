<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Full landing URL incl. utm_* / gclid can be longer than 255 chars.
            $table->text('source_page')->nullable()->change();
            // Path of the page the form was submitted from.
            $table->string('form_page', 255)->nullable()->after('source_page');
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('form_page');
            // source_page stays TEXT on rollback: shrinking could truncate saved URLs.
        });
    }
};
