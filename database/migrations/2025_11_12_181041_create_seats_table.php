<?php

use App\Models\Layout\Row;
use App\Models\Seat\Type;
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
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Row::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Type::class)->constrained()->restrictOnDelete();
            $table->string('label');
            $table->unsignedInteger('position');
            $table->timestamps();

            $table->unique(['row_id', 'position']);
            $table->unique(['row_id', 'label']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
