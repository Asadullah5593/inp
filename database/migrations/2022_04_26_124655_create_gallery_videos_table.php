<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGalleryVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gallery_videos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('disk');
            $table->bigInteger('album_id')->unsigned()->nullable();
            // $table->string('tab')->nullable();
            $table->string('title')->nullable();
            $table->bigInteger('video_id')->unsigned()->nullable();
            $table->string('video_url_type')->nullable();
            $table->text('video_url')->nullable();
            $table->bigInteger('video_thumbnail_id')->unsigned()->nullable();

            $table->foreign('album_id')->references('id')->on('albums')
                ->onUpdate('cascade')->onDelete('set null');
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
        Schema::dropIfExists('gallery_videos');
    }
}
