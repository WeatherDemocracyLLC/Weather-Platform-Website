<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToVoteChallengesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vote_challenges', function (Blueprint $table) {
            $table->string('is_temp_by_competitor')->after('is_temp')->nullable();
            $table->string('precipitation_id_by_competitor')->after('precipitation_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vote_challenges', function (Blueprint $table) {
            $table->dropColumn('is_temp_by_competitor');
            $table->dropColumn('precipitation_id_by_competitor');
        });
    }
}
