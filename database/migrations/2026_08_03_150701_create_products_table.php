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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->string('name');
            $table->string('price');
            $table->integer('id_category');
            $table->integer('id_brand');
            $table->unsignedInteger('status')->default(1)->comment("0:ko hdong,1:hdong");
            $table->unsignedTinyInteger('sale')->default(0);
            $table->string('company');
            $table->string('avatar');
            $table->text('detail')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
