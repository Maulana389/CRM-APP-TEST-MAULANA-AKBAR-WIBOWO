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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            $table->foreignId('division_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null');

            $table->string('name');

            $table->string('whatsapp');

            $table->string('email')
                ->nullable();

            $table->string('institution');

            $table->string('domicile');

            $table->text('needs');

            $table->enum('status', [
                'new',
                'contacted',
                'cold',
                'potential',
                'hot'
            ])->default('new');

            $table->string('source')
                ->default('import');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
