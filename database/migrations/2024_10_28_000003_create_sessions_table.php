<?php<?php<?php



use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Migrations\Migration;



return new class extends Migrationuse Illuminate\Database\Schema\Blueprint;use Illuminate\Database\Schema\Blueprint;

{

    public function up()use Illuminate\Support\Facades\Schema;use Illuminate\Support\Facades\Schema;

    {

        Schema::create('sessions', function (Blueprint $table) {

            $table->string('id')->primary();

            $table->foreignId('user_id')->nullable()->index();return new class extends Migrationreturn new class extends Migration

            $table->string('ip_address', 45)->nullable();

            $table->text('user_agent')->nullable();{{

            $table->longText('payload');

            $table->integer('last_activity')->index();    public function up()    /**

        });

    }    {     * Run the migrations.



    public function down()        Schema::create('sessions', function (Blueprint $table) {     */

    {

        Schema::dropIfExists('sessions');            $table->string('id')->primary();    public function up(): void

    }

};            $table->foreignId('user_id')->nullable()->index();    {

            $table->string('ip_address', 45)->nullable();        Schema::create('sessions', function (Blueprint $table) {

            $table->text('user_agent')->nullable();            $table->string('id')->primary();

            $table->longText('payload');            $table->foreignId('user_id')->nullable()->index();

            $table->integer('last_activity')->index();            $table->string('ip_address', 45)->nullable();

        });            $table->text('user_agent')->nullable();

    }            $table->text('payload');

            $table->integer('last_activity')->index();

    public function down()        });

    {    }

        Schema::dropIfExists('sessions');

    }    /**

};     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};