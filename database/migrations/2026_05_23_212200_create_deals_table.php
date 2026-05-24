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
        Schema::create('deals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lead_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('sales_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->string('product_name');

            $table->bigInteger('revenue');

            $table->enum('payment_method', [
                'transfer',
                'cash',
                'giro'
            ]);

            $table->enum('payment_type', [
                'full_payment',
                'termin'
            ]);

            $table->date('transaction_date');

            $table->timestamps();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
