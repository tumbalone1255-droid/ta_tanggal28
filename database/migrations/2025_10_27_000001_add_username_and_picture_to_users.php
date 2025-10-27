<?php<?php



use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;use Illuminate\Support\Facades\Schema;



return new class extends Migrationreturn new class extends Migration

{{

    public function up()    public function up(): void

    {    {

        Schema::table('users', function (Blueprint $table) {        Schema::table('users', function (Blueprint $table) {

            $table->string('username')->unique()->after('name');            $table->string('username')->unique()->after('email');

            $table->string('picture', 2048)->default('profile.jpg')->after('password');            $table->string('picture')->nullable()->after('role');

        });        });

    }    }



    public function down()    public function down(): void

    {    {

        Schema::table('users', function (Blueprint $table) {        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn(['username', 'picture']);            $table->dropColumn(['username', 'picture']);

        });        });

    }    }

};};