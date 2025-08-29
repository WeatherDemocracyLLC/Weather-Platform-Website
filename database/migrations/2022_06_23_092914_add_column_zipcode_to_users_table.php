<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnZipcodeToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('zipcode')->after('city')->nullable();
            $table->decimal('city_lat', 10, 7)->after('zipcode')->nullable();
            $table->decimal('city_long', 10, 7)->after('city_lat')->nullable();
            $table->string('points')->after('city_long')->default(0);
            $table->string('city_code')->after('points')->nullable();
            $table->string('state')->after('city_code')->nullable();
            $table->string('country')->after('state')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('zipcode');
            $table->dropColumn('city_lat');
            $table->dropColumn('city_long');
            $table->dropColumn('points');
            $table->dropColumn('city_code');
            $table->dropColumn('state');
            $table->dropColumn('country');
        });
    }
}
