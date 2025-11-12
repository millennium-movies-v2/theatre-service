<?php

use App\Models\Layout\Layout;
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
        Schema::create('seat_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Layout::class)->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->unsignedInteger('position');
            $table->timestamps();

            $table->unique(['layout_id', 'label']);
            $table->unique(['layout_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_rows');
    }
};
