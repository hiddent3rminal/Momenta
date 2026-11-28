<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('timeline_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->index(['timeline_id', 'event_date', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
