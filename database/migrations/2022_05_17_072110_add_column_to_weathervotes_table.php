<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToWeathervotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('weathervotes', function (Blueprint $table) {
            $table->string('max_weather')->after('precipitation_id')->nullable();
            $table->string('min_weather')->after('max_weather')->nullable();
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
            $table->dropColumn('max_weather');
            $table->dropColumn('min_weather');
        });
    }
}
