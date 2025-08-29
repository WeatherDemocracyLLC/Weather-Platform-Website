<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnVoteChallengeStatusToVoteChallenge extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vote_challenges', function (Blueprint $table) {
            $table->integer('vote_challenge_status')->after('vote_date')->comment('1 => user, 2 => competitor, 3 => tie, 4 => No one')->nullable();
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
            $table->dropColumn('vote_challenge_status');
        });
    }
}
