<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('channel', ['pos', 'online'])->default('pos')->after('user_id');
            $table->enum('payment_status', ['unpaid', 'paid', 'canceled'])->default('unpaid')->after('channel');
            $table->enum('pickup_status', ['waiting', 'ready', 'picked_up', 'canceled'])->default('waiting')->after('payment_status');
            $table->string('pickup_code', 20)->nullable()->unique()->after('pickup_status');
            $table->dateTime('pickup_deadline')->nullable()->after('pickup_code');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'channel',
                'payment_status',
                'pickup_status',
                'pickup_code',
                'pickup_deadline'
            ]);
        });
    }
};