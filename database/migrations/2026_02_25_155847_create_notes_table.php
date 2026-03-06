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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('title',255);
            $table->string('description',255)->nullable();
            $table->boolean('done')->default(false);
            /* $table->integer('ex');
            $table->float('ex');
            $table->double('ex');
            $table->enum('state', ['DRAFT', 'PUBLISHED', 'ARCHIVED']);
            $table->text('ex'); */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
