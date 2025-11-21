<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTwiceDailyApiDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('twice_daily_api_data', function (Blueprint $table) {
            $table->id();
            $table->json('gold_data')->nullable(); // Gold prices
            $table->json('currency_data')->nullable(); // Currency rates
            $table->json('sports_data')->nullable(); // Sports data
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('twice_daily_api_data');
    }
}
