<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateButterfliesTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('butterflies_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('butterflies_title')->nullable();
            $table->string('butterflies_image')->nullable();
            $table->integer('butterflies_type')->nullable();
            $table->integer('sub_butterflies_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('butterflies_types');
    }
}
