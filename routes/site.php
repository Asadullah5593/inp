<?php
use Illuminate\Support\Facades\Route;

$page = settingHelper('page_detail_prefix') ?? 'page';
$article = settingHelper('article_detail_prefix') ?? 'article';

Route::feeds();

Route::get('/delete-category-post','ArticleController@deletePostCategory')->name('delete.postCategory');
Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'isInstalledCheck']
    ],
    function () use($page, $article){

    	Route::group(['middleware' => ['XSS']], function () {
			Route::get('/', 'HomeController@home')->name('home');
			//start auth route
			Route::get('/login', 'UserController@showLoginForm')->name('site.login.form');
			Route::post('/login', 'UserController@login')->name('site.login');
			Route::get('/register', 'UserController@showRegistrationForm')->name('site.register.form');
			Route::post('/register', 'UserController@register')->name('site.register');
			Route::get('/logout', 'UserController@logout')->name('site.logout');
			Route::get('activation/{email}/{activationCode}','UserController@activation');
			Route::get('/forgot-password','UserController@forgotPassword')->name('forget-password');
			Route::post('/forgot-password','UserController@postForgotPassword')->name('do-forget-password');
			Route::get('reset/{email}/{activationCode}','UserController@resetPassword');
	        Route::post('reset/{email}/{activationCode}','UserController@PostResetPassword')->name('reset-password');
	        //end auth route

			Route::get('search', 'ArticleController@search')->name('article.search');
			Route::get('get-read-more-post-search', 'ArticleController@getReadMorePostSearch');

			Route::post('article/post/comment', 'CommentController@save')->name('article.save.comment');
			Route::post('article/post/comment/reply', 'CommentController@saveReply')->name('article.save.reply');
			Route::get('submit/news', 'ArticleController@submitNewsForm')->name('submit.news.form');
			Route::post('submit/news', 'ArticleController@saveNews')->name('submit.news.save');
			Route::post('site/send/message', 'PageController@sendMessage')->name('site.send.message');
			Route::post('poll-store', 'PollController@savePoll')->name('site.poll.store');
			Route::get('site-switch-langauge', 'CommentController@switchLanguage');
			Route::get('mode-change', 'CommentController@modeChange');
			Route::get('category/{slug}','ArticleController@postByCategory')->name('site.category');
			// Route::get('category-new/{slug}','ArticleController@postByCategoryNew')->name('site.category.new');
			Route::get('category-name/{category}/{slug}/{category_name}','ArticleController@postByCategoryName')->name('site.category-name');
			Route::get('class-name/{category}/{slug}/{sub_class_id}','ArticleController@postByClassName')->name('site.class-name');
			Route::get('class-name-detail/{category_id}/{slug}/{sub_category_id}/{sub_class_id}','ArticleController@postByClassNameDetail')->name('site.class-name-detail');

			Route::get('subCategory/{category}/{slug}','ArticleController@postByVideoCategory')->name('site.video-category');

			Route::get('sub-category/{category}/{slug}','ArticleController@postBySubCategory')->name('site.sub-category');
			Route::get('sub_category_name_photos_wpk/{category}/{slug}','ArticleController@postBySubCategoryName')->name('site.sub_category_name_photos_wpk');

			Route::get('get-read-more-post-subcategory','ArticleController@getPostSubcategory');
			Route::get('get-read-more-post-category','ArticleController@getReadMorePostCategory');
			Route::get('tags/{slug}','ArticleController@postByTags')->name('site.tags');
			Route::get('get-read-more-post-tags','ArticleController@getReadMorePostTags');
			Route::get('get-read-more-post','ArticleController@getReadMorePost');
			Route::get('get-read-more-post-profile','ArticleController@getReadMorePostProfile');
            //		author panel
            Route::get('author-profile/{id}', 'AuthorController@profile')->name('site.author');

            Route::group(['middleware'=>['loginCheck']],function() {
                //      update profile
                Route::get('my-profile', 'AuthorController@myProfile')->name('site.profile');

                Route::get('author-profile-edit', 'AuthorController@myProfileEdit')->name('site.profile.form');
                Route::post('author-profile-update', 'AuthorController@myProfileUpdate')->name('site.profile.save');

                Route::get('author-social', 'AuthorController@social')->name('site.author.socials');
                Route::post('author-social', 'AuthorController@socialUpdate')->name('site.author.socials.update');

                Route::get('author-preference', 'AuthorController@preference')->name('site.author.preference');
                Route::post('author-preference', 'AuthorController@preferenceUpdate')->name('site.author.preference.update');

                // author password
                Route::get('author-password', 'AuthorController@changePassword')->name('site.author.password');
            });
            //		article by dates
            Route::get('date/{date}', 'ArticleController@postByDate')->name('article.date');
			Route::get('get-read-more-post-date', 'ArticleController@getReadMorePostDate');

			//quiz-routes
			Route::get('get-quiz-answer-array', 'QuizController@getAnswerArray');
			Route::get('get-quiz-result-array', 'QuizController@getResultArray');

            Route::get('post/reaction', 'ReactionController@postReaction');

            Route::get('albums', 'PageController@imageAlbums')->name('image.albums');
            Route::get('album-gallery/{slug}', 'PageController@imageGallery')->name('album.gallery');

            Route::get('feeds', 'PageController@feed')->name('feeds');

            Route::get('contact-us', 'HomeController@contactUs')->name('contact-us');

            Route::get('termsconditions', 'HomeController@termsConditions')->name('termsconditions');

            Route::get('about-us', 'HomeController@aboutUs')->name('about-us');

			Route::get('/gold-rates', 'HomeController@goldRates')->name('goldRates');
			Route::get('/currency-rates', 'HomeController@currencyRates')->name('currencyRates');
			Route::get('/prayer_times', 'HomeController@prayerTimes')->name('prayerTimes');
			Route::post('/get-prayer-times', 'HomeController@getPrayerTimes')->name('getPrayerTimes');
			Route::get('/sports_data', 'HomeController@sportsData')->name('sportsData');

			// In routes/web.php
			Route::get('/manual-update', function() {
				return app(App\Http\View\Composers\HeaderWidgetComposer::class)->manualUpdateTwiceDailyData()
					? "Update successful"
					: "Update failed";
			});

			Route::get('404', 'PageController@notFound')->name('404');
			Route::get('403',  'PageController@accessDenied')->name('403');

			Route::get('category-sections', 'HomeController@categorySections')->name('home.category.sections');
			Route::get('widgets-section', 'HomeController@widgetsSection')->name('home.widgets.section');
		});
		Route::group(['prefix' => $article], function(){
		    Route::get('/{id}', 'ArticleController@show')->name('article.detail');
		});

		Route::group(['prefix' => $page], function(){
		    Route::get('/{slug}', 'PageController@page')->name('site.page');
		});

        Route::get('ad/{id}', 'ArticleController@mobileArticleDetail')->name('article.detail.mobile');

		// Social login
		Route::get('login/{provider}', 'SocialController@redirect');
		Route::get('login/{provider}/callback', 'SocialController@Callback');

		// Route::get('news-detail/{id}', 'HomeController@getNewsDetail')->name('news.detail');

		Route::get('news-detail/{category}/{slug}', 'HomeController@getNewsDetail')->name('news.detail');
		// Route::get('news-detail/{slug}', 'HomeController@getNewsDetail')->name('news.detail');
		
		// Special route for blogs to remove news-detail prefix
		Route::get('blogs/{slug}', 'HomeController@getNewsDetail')->name('blogs.detail');

		Route::get('article-detail/{category}/{slug}', 'HomeController@getArticleDetail')->name('article.details');
		
		// Route::get('article-detail/{id}', 'HomeController@getArticleDetail')->name('article.details');
		
		Route::get('search-word/{word}', 'HomeController@searchWord')->name('search.word');
		
		Route::get('gallery-items/{option}', 'HomeController@getGalleryItems')->name('gallery.items');

		Route::get('search-detail/{word}', 'HomeController@searchDetail')->name('search.detail');
		
		Route::get('rss-feed', 'RssSubscriptionController@index')->name('rss.feeds');

		Route::get('/social-media-share', 'SocialShareButtonsController@ShareWidget')->name('social-media-share');
		
		Route::get('video-detail/{id}/{slug}', 'HomeController@getVideoDetail')->name('video.detail');
		Route::get('image-detail/{id}', 'HomeController@getImageDetail')->name('image.detail');
		Route::get('image-detail-home/{id}', 'HomeController@getImageDetailHome')->name('image.detail.home');
		Route::get('images-categories/{id}', 'HomeController@getImagesCategories')->name('image.categories');
		Route::get('videos-categories/{id}', 'HomeController@getVideosCategories')->name('video.categories');

		Route::post('subscribe-rss', 'RssSubscriptionController@subscribeRss')->name('subscribe-rss');

		Route::post('contactusform', ['uses' => 'ArticleController@contactPost','as' => 'contactusform']);

		Route::get('sendbasicemail','MailController@basic_email');

		Route::get('sitemap','SitemapController@sitemap')->name('sitemap');
		Route::get('/sitemap.xml','SitemappController@index')->name('site.sitemap');

		Route::get('inp/rss/{category?}', 'HomeController@feed')->name('inp.rss');
		
		Route::get('update-site-language/{lang}', 'HomeController@updateLanguage')->name('update-site-language');
		
		Route::get('test', 'DataImportController@test')->name('test');

		Route::get('import', 'DataImportController@importCSV')->name('import');
		
		// Route::get('import_users', 'DataImportController@importUsersCSV')->name('import_users');
		
		
		Route::post('update-site-language/{?lang}', [
			'uses' => 'HomeController@updateLanguage',
			'as' => 'update.site.language'
		]);
		
	 }
);