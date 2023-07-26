<?php

use Illuminate\Database\Seeder;
use Modules\Gallery\Entities\Image;

class DefaultImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Image::insert([
            'disk'                  => 'local',
            'original_image'        => 'images/default-post-image.jpg',
            'og_image'              => 'images/default-post-image.jpg',
            'thumbnail'             => 'images/default-post-image.jpg',
            'big_image'             => 'images/default-post-image.jpg',
            'big_image_two'         => 'images/default-post-image.jpg',
            'medium_image'          => 'images/default-post-image.jpg',
            'medium_image_two'      => 'images/default-post-image.jpg',
            'medium_image_three'    => 'images/default-post-image.jpg',
            'small_image'           => 'images/default-post-image.jpg',
        ]);
    }
}
