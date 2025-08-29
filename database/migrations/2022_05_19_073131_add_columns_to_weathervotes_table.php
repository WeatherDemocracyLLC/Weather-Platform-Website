<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToWeathervotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('weathervotes', function (Blueprint $table) {
            $table->integer('vote_accurate')->after('min_weather')->comment('1 => Yes, 2 => No')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('weathervotes', function (Blueprint $table) {
            $table->dropColumn('vote_accurate');
        });
    }
}
