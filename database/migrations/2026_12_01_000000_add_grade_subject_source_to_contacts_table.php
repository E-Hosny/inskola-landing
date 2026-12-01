<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('grade', 50)->nullable()->after('phone');
            $table->string('subject', 50)->nullable()->after('grade');
            $table->string('source_page', 255)->nullable()->after('message');
        });

        // The form now treats name and message as optional. The original
        // create_contacts migration made them NOT NULL; relax that without
        // touching existing rows.
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->text('message')->nullable()->change();
        });
    }

    public function down(): void
    {
        // name/message stay nullable on rollback: restoring NOT NULL would fail
        // for rows saved without them.
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['grade', 'subject', 'source_page']);
        });
    }
};
