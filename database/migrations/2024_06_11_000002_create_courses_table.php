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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->text('description');
            $table->text('objectives')->nullable();
            $table->string('category'); // Bilan, Plan d'action, Formation, etc.
            $table->integer('duration_hours');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('level')->default('débutant'); // débutant, intermédiaire, avancé
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('max_participants')->default(30);
            $table->integer('current_participants')->default(0);
            $table->string('instructor')->nullable();
            $table->string('location')->nullable();
            $table->string('format')->default('présentiel'); // présentiel, en ligne, hybride
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
