<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('location')->nullable()->after('description');
            $table->date('event_date')->nullable()->after('location');
            $table->string('author')->default('Tim Redaksi HOBI')->after('event_date');
        });

        DB::table('galleries')->whereNull('author')->update(['author' => 'Tim Redaksi HOBI']);
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['location', 'event_date', 'author']);
        });
    }
};
