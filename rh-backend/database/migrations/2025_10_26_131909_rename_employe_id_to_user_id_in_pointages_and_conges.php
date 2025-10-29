<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
   public function up(): void
{
    Schema::table('pointages', function (Blueprint $table) {
        $table->renameColumn('employe_id', 'user_id');
    });

    Schema::table('conges', function (Blueprint $table) {
        $table->renameColumn('employe_id', 'user_id');
    });
}

public function down(): void
{
    Schema::table('pointages', function (Blueprint $table) {
        $table->renameColumn('user_id', 'employe_id');
    });

    Schema::table('conges', function (Blueprint $table) {
        $table->renameColumn('user_id', 'employe_id');
    });
}

};
