<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0588_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->date('follow_up_on')->nullable();
            $table->text('entry_body')->nullable();
            $table->string('severity');
            $table->string('witness_name');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0588_diary');
    }
};
