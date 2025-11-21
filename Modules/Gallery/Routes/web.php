<?php
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'isInstalledCheck']
    ],
    function () {
        Route::prefix('gallery')->group(function() {
            Route::group(['middleware' => ['loginCheck']], function () {

                Route::get('/', 'GalleryController@imageGallery')->name('image-gallery');
                Route::post('image-upload', 'GalleryController@imageUpload')->name('image-upload');
                Route::delete('delete-image', 'GalleryController@deleteImage')->name('delete-image');

                Route::post('video-upload', 'GalleryController@videoUpload')->name('video-upload');
                Route::delete('delete-video', 'GalleryController@deleteVideo')->name('delete-video');

                Route::post('audio-upload', 'GalleryController@audioUpload')->name('audio-upload');
                Route::delete('delete-audio', 'GalleryController@deleteAudio')->name('delete-audio');

                Route::get('fetch-image', 'GalleryController@fetchImage')->name('fetch-image');
                Route::get('fetch-banner-image', 'GalleryController@fetchBannerImage')->name('fetch-banner-image');

                Route::get('fetch-video', 'GalleryController@fetchVideo')->name('fetch-video');
                Route::get('fetch-audio', 'GalleryController@fetchAudio')->name('fetch-audio');


//               album-routes

                Route::get('image-albums', 'AlbumController@albums')->name('albums')->middleware('permissionCheck:album_read');
                Route::post('add-album', 'AlbumController@addAlbum')->name('add-album')->middleware('permissionCheck:album_write');
                Route::get('edit-album/{id}', 'AlbumController@editAlbum')->name('edit-album')->middleware('permissionCheck:album_write');
                Route::post('update-album', 'AlbumController@updateAlbum')->name('update-album')->middleware('permissionCheck:album_write');
                Route::post('/get-sub-categories', 'AlbumController@getSubCategories')->name('getSubCategories');

                Route::post('/get-sub-cclasses', 'AlbumController@getSubClasses')->name('getSubClasses');

//                Route::get('album-categories', 'AlbumController@categories')->name('album-categories')->middleware('permissionCheck:album_read');
//                Route::post('add-album-category', 'AlbumController@addCategory')->name('add-album-category')->middleware('permissionCheck:album_write');
//                Route::get('edit-album-category/{id}', 'AlbumController@editCategory')->name('edit-album-category')->middleware('permissionCheck:album_write');
//                Route::post('update-album-category', 'AlbumController@updateCategory')->name('update-album-category')->middleware('permissionCheck:album_write');
                Route::post('podcasts-save','GalleryController@audioUpload')->name('podcasts.save');

                Route::get('images', 'AlbumController@index')->name('images')->middleware('permissionCheck:album_read');
                Route::get('videos', 'AlbumController@videos')->name('videos')->middleware('permissionCheck:album_read');
                Route::get('podcast', 'AlbumController@podcast')->name('podcast');

                Route::get('add-podcast','AlbumController@addPodcast')->name('add-podcast');

                Route::get('add-gallery-image', 'AlbumController@addImage')->name('add-gallery-image')->middleware('permissionCheck:album_write');
                Route::post('add-album-image', 'AlbumController@saveImageGallery')->name('add-album-image')->middleware('permissionCheck:album_write');
                Route::get('edit-gallery-image/{id}', 'AlbumController@editImage')->name('edit-gallery-image')->middleware('permissionCheck:album_write');
                Route::post('update-album-image', 'AlbumController@updateImage')->name('update-album-image')->middleware('permissionCheck:album_write');

                Route::get('add-gallery-video', 'AlbumController@addVideo')->name('add-gallery-video')->middleware('permissionCheck:album_write');
                Route::post('add-album-video', 'AlbumController@saveVideoGallery')->name('add-album-video')->middleware('permissionCheck:album_write');
                Route::get('edit-gallery-video/{id}', 'AlbumController@editVideo')->name('edit-gallery-video')->middleware('permissionCheck:album_write');
                Route::post('update-album-video', 'AlbumController@updateVideo')->name('update-album-video')->middleware('permissionCheck:album_write');

                Route::post('/album/fetch', 'AlbumController@fetchAlbum')->name('album-fetch')->middleware('permissionCheck:album_read');
                Route::post('/album/tabs/fetch', 'AlbumController@fetchTabs')->name('album-tabs-fetch')->middleware('permissionCheck:album_read');

                Route::post('set-cover', 'AlbumController@setCover')->name('set-cover')->middleware('permissionCheck:album_write');

                Route::get('/filter', 'AlbumController@filterImage')->name('filter-image')->middleware('permissionCheck:album_read');
                Route::get('/filtervideo', 'AlbumController@filterVideos')->name('filter-video')->middleware('permissionCheck:album_read');


            });
        });
    }

);

Route::get('delete_image', 'GalleryController@delete_image');
