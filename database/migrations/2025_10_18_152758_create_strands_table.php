<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_strands_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('strands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('track_id')->constrained()->onDelete('cascade');
            $table->string('name'); // STEM, ABM, HUMSS, ICT, HE, etc.
            $table->string('code')->unique(); // STEM, ABM, HUMSS, ICT, HE
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->unique(['track_id', 'code']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('strands');
    }
};
