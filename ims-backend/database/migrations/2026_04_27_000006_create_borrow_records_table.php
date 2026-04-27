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
        Schema::create('borrow_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')
                ->constrained('items')
                ->cascadeOnDelete();

            $table->string('borrower_name');
            $table->string('borrower_contact');

            $table->integer('quantity');

            $table->timestamp('borrowed_at');
            $table->timestamp('expected_return_at');
            $table->timestamp('returned_at')->nullable();

            $table->string('status')->default('BORROWED');

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

        });
        
            DB::statement("
                ALTER TABLE borrow_records 
                ADD CONSTRAINT check_quantity_positive CHECK (quantity > 0)
            ");

            DB::statement("
                ALTER TABLE borrow_records 
                ADD CONSTRAINT check_borrow_status 
                CHECK (status IN ('BORROWED','RETURNED','OVERDUE'))
            ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrow_records');
    }
};
