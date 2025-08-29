<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoteChallengesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vote_challenges', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->bigInteger('competitor_id');
            $table->string('vote_temp_value');
            $table->string('vote_temp_value_by_competitor')->nullable();
            $table->boolean('is_challenge_accept')->default(0);
            $table->boolean('is_vote_accurate')->nullable();
            $table->boolean('is_temp')->comment("0->low temp,1->high temp")->nullable();
            $table->integer('precipitation_id')->nullable();
            $table->string('max_weather')->nullable();
            $table->string('min_weather')->nullable();
            $table->string('city')->nullable();
            $table->string('city_code')->nullable();
            $table->date('vote_date')->nullable();
            // $table->integer('city_id')->nullable();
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
        Schema::dropIfExists('vote_challenges');
    }
}
