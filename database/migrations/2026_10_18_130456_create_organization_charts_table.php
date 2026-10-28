<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organization_charts', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable(); 
            $table->integer('parent_id')->nullable(); 
            $table->string('name_kh');
            $table->string('name_en');
            $table->string('position')->nullable();
            $table->string('photo')->nullable();
            $table->integer('order')->default(0);
            $table->index('parent_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_charts');
    }
};
