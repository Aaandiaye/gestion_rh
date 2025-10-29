<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('prenom')->nullable();
            $table->string('nom')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('poste')->nullable();
            $table->string('service')->nullable();
            $table->date('date_embauche')->nullable();
            $table->string('type_contrat')->nullable();
            $table->string('contact')->nullable();
            $table->integer('conges_restants')->nullable();
            $table->string('role')->default('employe'); // admin / responsable / employe
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
