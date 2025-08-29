<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('login', 'API\UserController@login')->name('userLogin');
Route::post('register', 'API\UserController@register')->name('userRegister');
Route::post('select-butterfly', 'API\UserController@selectButterfly')->name('select-butterfly');
Route::post('email_verfiy', 'API\UserController@email_verfiy')->name('email_verfiy');
Route::post('verify_otp', 'API\UserController@verify_otp')->name('verify_otp');
Route::post('get_static_content', 'API\UserController@get_static_content')->name('staticContent');
Route::post('forgot_password','API\UserController@forgot_password');
Route::post('verify_forgot_otp','API\UserController@verify_forgot_otp');
Route::post('reset_password','API\UserController@reset_password');
//Meteorologist API 
Route::post('meteorologist_register', 'API\Meteorologist@register')->name('MeteorologistRegister');
Route::post('meteorologist_login', 'API\Meteorologist@login')->name('MeteorologistLogin');
Route::post('meteorologist_email_verfiy', 'API\Meteorologist@email_verfiy')->name('meteorologist_email_verfiy');
Route::post('meteorologist_verify_otp', 'API\Meteorologist@verify_otp')->name('meteorologist_verify_otp');
Route::post('meteorologist_get_static_content', 'API\Meteorologist@get_static_content')->name('staticContent');
Route::post('meteorologist_forgot_password','API\Meteorologist@forgot_password');
Route::post('meteorologist_verify_forgot_otp','API\Meteorologist@verify_forgot_otp');
Route::post('meteorologist_reset_password','API\Meteorologist@reset_password');

Route::get('minmaxweather','API\UserController@minmaxweather');

Route::get('butterfly-badges','API\ButterfliesController@index');

Route::post('try-push','API\UserController@TryBeamPush');

Route::post('push','API\UserController@push');

Route::get('get-alerts','API\UserController@getAlert');

// Route::get('callback_auth','API\UserController@callback');

Route::get('top-5-metrologist','API\Weathervote@topMetrologist');

Route::group(['middleware' => ['auth:api']], function () {
	Route::get('logout','API\UserController@logout');
	Route::post('vote','API\UserController@weathervoteApi');
	Route::get('precipitations','API\Weathervote@precipitations');
	//show all vote in user
	// Route::get('view_votes','API\Weathervote@view_vote');
	Route::get('view_votes','API\Meteorologist@view_vote');
	//user view profile 
	Route::get('get_details', 'API\UserController@get_details');
	Route::post('update_profile', 'API\UserController@update_profile');
	Route::post('update_profile_image', 'API\UserController@updateProfileimage');
	//update password in user
	Route::post('change-password','API\UserController@changepassword');
	Route::get('about_us','API\UserController@about_us');

	//post in user
	Route::post('create_post','API\UserController@posts');
	Route::post('get_post_by_user','API\UserController@getPostbyuser');
	Route::post('get_post_images_by_user','API\UserController@getPostimagesbyuser');
	Route::post('home-posts','API\UserController@homePosts');
	Route::get('home-posts-paginate','API\UserController@homePostsPaginate'); // pagination
	Route::post('post-by-id','API\UserController@postByid'); // pagination
	Route::post('front-user-profile','API\UserController@frontuserProfile');
	Route::post('type-of-users','API\UserController@Typeofuser');
	Route::post('post-like','API\PostController@likeDislike');
	Route::post('post-comment','API\PostController@post_comment');
	Route::post('get-post-comment','API\PostController@get_post_comment');
	Route::post('edit-post/{id}','API\PostController@update');
	Route::delete('delete-post/{id}','API\PostController@destroy');

	/* weather related APIs */
	Route::post('my-weather-vote','API\UserController@follow_weather_votes');
	Route::post('my-weather-vote-list','API\UserController@my_weather_votes_list');
	Route::post('contact-us','API\UserController@contact_us');
	Route::post('top-five','API\UserController@topfiveuser');
	Route::post('account-delete', 'API\UserController@deleteAccount');

	/* follower module */
	// Route::post('','API\UserController@profilePrivatestatus');
	Route::post('follow-unfollow','API\FollowersController@follow_unfollow');
	Route::get('follower-list','API\FollowersController@follower_list');
	Route::get('following-list','API\FollowersController@following_list');
	Route::post('follow-request-accept-reject','API\FollowersController@followRequestAccepted');
	Route::get('follow-requests-list','API\FollowersController@followRequestsList');
	
	Route::post('send-message','User\MessageController@sendMessage');
	Route::post('get-chat','User\MessageController@getallMessages');
	/* follower module */

	Route::get('mayor-list','API\UserController@selectMayor');

	Route::post('me-as-mayor','API\UserController@me_as_mayor');
	Route::get('mobile-home-mayor','API\UserController@mobilehomemayor');

	/* vote challenge apis start */
	Route::post('challenge-vote','API\VotechallengeController@votechallenge');
	Route::get('challenge-by-me-list','API\VotechallengeController@challengebymelist');
	Route::get('challenge-by-friends-list','API\VotechallengeController@challengebyfriendslist');
	Route::post('challenge-accept','API\VotechallengeController@challengeAccept');
	/* vote challenge apis end*/

	Route::post('public-private-option','API\UserController@profilePrivatestatus');

	/* Push notification */
	Route::resource('pushnofification', PushnofificationContreoller::class);
});
