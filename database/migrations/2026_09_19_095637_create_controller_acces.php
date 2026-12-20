<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('controller_acces', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('token')->unique();
            $table->timestamps();
        });

        Schema::create('controller_releves', function (Blueprint $t) {
            $t->id();
            $t->foreignId('controller_id')->constrained("controller_acces","id")->cascadeOnDelete();
            $t->unsignedBigInteger('local_id');
            $t->uuid('user_uid')->nullable()->constrained('users', 'uid')->onDelete('set null');
            $t->string('user_card')->nullable();
            $t->text('justificatif')->nullable();
            $t->dateTime('heure_scan');
            $t->dateTime('heure_sortie')->nullable();
            $t->dateTime('heure_retour')->nullable();
            $t->timestamps();

            $t->unique(['controller_id', 'local_id']);
        });

        Schema::create('controller_releves_etat', function (Blueprint $t) {
            $t->id();
            $t->foreignId('controller_id')->constrained("controller_acces","id")->cascadeOnDelete();
            $t->boolean('ouverture');
            $t->boolean('is_key_inside');
            $t->timestamps();

            $t->unique(['controller_id', 'local_id']);
        });

        Schema::create('controller_demandes_distance', function (Blueprint $t) {
            $t->id();
            $t->foreignId('controller_id')->constrained("controller_acces","id")->cascadeOnDelete();
            $t->uuid('user_uid')->nullable()->constrained('users', 'uid')->onDelete('set null');
            $t->string('justificatif')->nullable();
            $t->timestamp('traitee_at')->nullable(); // rempli quand la badgeuse l'a récupérée
            $t->timestamps();

            $t->index(['controller_id', 'traitee_at']);
        });

        Schema::create('entite_acces', function (Blueprint $table) {
            $table->foreignId('controller_id')
                ->constrained('controller_acces')
                ->onDelete('cascade');

            $table->foreignUuid('entite_uid')
                ->constrained('entites', 'uid')
                ->onDelete('cascade');

            $table->unique(['controller_id', 'entite_uid']);
        });

        Schema::create('user_acces', function (Blueprint $table) {
            $table->foreignId('controller_id')
                ->constrained('controller_acces')
                ->onDelete('cascade');

            $table->foreignUuid('user_uid')
                ->constrained('users', 'uid')
                ->onDelete('cascade');

            $table->foreignUuid('add_by_user')
                ->nullable()
                ->constrained('users', 'uid')
                ->onDelete('set null');

            $table->timestamps();

            $table->unique(['controller_id', 'user_uid']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_acces');
        Schema::dropIfExists('entite_acces');
        Schema::dropIfExists('controller_acces');
    }
};
