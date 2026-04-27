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
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            $table->integer('quantity')->default(0);
            $table->integer('min_quantity')->default(0);

            $table->string('serial_number')->nullable();
            $table->text('image_url')->nullable();

            $table->foreignId('place_id')
                ->constrained('places')
                ->cascadeOnDelete();

            $table->string('status')->default('IN_STORE');

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
           
        });

         // PostgreSQL CHECK constraints
            DB::statement("
                ALTER TABLE items 
                ADD CONSTRAINT check_quantity_non_negative CHECK (quantity >= 0)
            ");

            DB::statement("
                ALTER TABLE items 
                ADD CONSTRAINT check_min_quantity_non_negative CHECK (min_quantity >= 0)
            ");

            DB::statement("
                ALTER TABLE items 
                ADD CONSTRAINT check_status_valid 
                CHECK (status IN ('IN_STORE','BORROWED','DAMAGED','MISSING'))
            ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
