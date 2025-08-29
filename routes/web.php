<?php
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

require_once __DIR__.'/backend/admin.php';

Route::get('/clear-cache', function () {
	Artisan::call('route:clear');
	Artisan::call('config:clear');

	return "Cache is cleared";
});

//sagar codeW
Auth::routes(['verify' => true]);
//--------------------------
Auth::routes();
Route::get('/', 'HomeController@index')->name('frontHome');
/* Route::get('/admin', 'Admin\CommonController@index')->name('Home');
Route::post('/admin_login', 'Admin\CommonController@login')->name('AdminLogin');
Route::get('logoutinadmin', 'Admin\CommonController@adminlogout')->name('adminLogout'); */

/*live wire call*/
// Route::livewire('forgetpassword', 'forget-password')->section('body');
/*End of livewire call */

Route::get('/about_us', 'HomeController@about_us')->name('aboutUs');
Route::get('/contact_us', 'HomeController@contact_us')->name('contactUs');
Route::post('/contact-us', 'HomeController@contact_submit');
Route::get('/gallery', 'HomeController@gallery')->name('Gallery');
Route::get('/login', 'HomeController@login')->name('Login');
Route::get('/vote_now', 'HomeController@vote_now')->name('Vote');
Route::get('/privacy_policy', 'HomeController@privacy_policy')->name('privacyPolicy');
Route::get('/register', 'HomeController@register')->name('Register');
Route::get('/term_conditions', 'HomeController@term_conditions')->name('termsConditions');
Route::get('/forgot_password', 'CommonController@forgot_password')->name('forgotPassword');
Route::post('/forgot_password', 'CommonController@forgotPass')->name('forgotPass');
Route::post('/sendotp', 'CommonController@sendotp')->name('sendotp');
Route::get('/send_otp', 'CommonController@send_otp')->name('send_otp');
Route::post('/verifyotp', 'CommonController@verifyotp')->name('verifyotp');
// Route::get('/verifyotp', 'CommonController@verifyotp')->name('verifyotp');
Route::post('/reset_password', 'CommonController@reset_password')->name('reset_password');
Route::get('/resetpassword', 'CommonController@reset_password_view')->name('resetpassword');
Route::post('password', 'CommonController@resetPassword')->name('resetPassword');
Route::get('reset/password/{token}', 'CommonController@reset_password_page')->name('reset_password_page');
Route::post('do_login', 'CommonController@do_login')->name('doLogin');
Route::get('logout', 'CommonController@logout')->name('userLogout');
Route::post('save_user', 'CommonController@register')->name('saveUser');

Route::post('latlong', 'User\HomeController@getlatlong')->name('latlong');

Route::get('otp-verify', 'HomeController@otpverify')->name('otp-verify');
Route::post('otp-verify-submit', 'CommonController@otpverifySubmit')->name('otp-verify-submit');
Route::post('otp-verify-forgot', 'CommonController@otpverifyForgot')->name('otp-verify-forgot');
Route::get('badge-selection', 'HomeController@badgeSelection')->name('badge-selection');
Route::post('select-butterfly', 'HomeController@badgeSelectionSubmit')->name('badge-selection-submit');

/* Route::group(['middleware' => 'auth.admin', 'prefix' => 'admin'], function () {
	Route::get('dashboard', 'Admin\CommonController@dashboard')->name('adminDashboard');
	Route::get('logout', 'HomeController@logout')->name('adminLogout');
	//sagar code
	Route::get('terms-conditions', 'Admin\CommonController@terms_conditions');
	Route::post('update-terms', 'Admin\CommonController@updateterms');
	//user management
	Route::get('userlist', 'Admin\CommonController@userlist');
	Route::get('useredit/{id}', 'Admin\CommonController@user_details')->name('admin.useredit');
	Route::post('user_profile_update', 'Admin\CommonController@user_profile_update')->name('user_profile_update');
	//this code for metrologist for
	Route::get('metrolist', 'Admin\CommonController@metrolist');
}); */

Route::post('resend-otp', 'CommonController@resendOtp')->name('resendOtp');

Route::post('homepage', 'HomeController@homepage');

Route::post('post-delete','User\ProfileController@deletePost');

Route::group(['middleware' => 'auth.customer', 'prefix' => 'user'], function () {

	Route::get('dashboard', 'User\HomeController@dashboard')->name('userDashboard');

	Route::get('logout', 'User\HomeController@logout')->name('userLogout');

	Route::post('weathervote', 'User\HomeController@weathervote')->name('weathervote');
	// messaging
	Route::get('messages', 'User\MessageController@index')->name('messages');

	Route::get('/messagelist/{id}', 'User\MessageController@getMessage')->name('messagelist');

	Route::post('message_chat', 'User\MessageController@MessageWeb')->name('web-chat');
	// my profile
	Route::get('profile', 'User\ProfileController@index')->name('profile');

	Route::post('create_post_web', 'User\ProfileController@web_add_post')->name('create-post');
	// my weather vote
	Route::get('weathervote', 'User\WeathervoteController@index')->name('weathervote');
	// my weathermayor vote
	Route::get('weathermayor', 'User\WeathermayorController@index')->name('weathermayor');

	Route::get('edit-profile', 'User\ProfileController@edit_profile')->name('edit_profile');

	Route::post('update-profile', 'User\ProfileController@update_profile')->name('update-profile');

	Route::post('update_profile_image', 'API\UserController@updateProfileimageWeb');

	// Route::post('change-password','API\ProfileController@changepassword');
	Route::get('metrologist-list','User\HomeController@metrologist_list');

	Route::get('user-list','User\HomeController@user_list');
	/* ----------------------------Post timeline routes-------------------------------- */
	Route::get('update-post/{id}', 'User\ProfileController@showpost')->name('update-post');

	Route::post('update-post', 'User\ProfileController@updatepost');
	/* ----------------------------Post timeline routes-------------------------------- */
	Route::get('metrologist-profile/{id}', 'Meterologists\MeterologistController@index');

	Route::get('user-profile/{id}', 'User\ProfileController@user_profile')->name('front.user.profile');

	Route::get('challenge', 'User\ProfileController@challenge')->name('challenge'); // setting copy page

	Route::get('challengeuserlist','User\ProfileController@challengeuserlist');// metrologist copy page

	Route::post('challenge-vote-web','API\VotechallengeController@votechallengeWeb');

	Route::post('challenge-accept','API\VotechallengeController@challengeAccept');

	Route::post('challenge-vote-details','User\ProfileController@challenge_vote_details');
	
	Route::post('weeky-forcast','User\HomeController@weeklyForcast');

	Route::get('weekly-days-forcast','User\HomeController@weeklyDaysForcast');

	Route::post('noti_redirect','User\PushRedirectController@noti_redir');

	Route::post('request-accept','API\FollowersController@acceptRequest');

	Route::post('request-reject','API\FollowersController@rejectRequest');

	Route::post('public-private-option','API\UserController@profilePrivatestatusWeb');

	Route::get('top-five','User\ProfileController@topfiveuser');
});

Route::group(['middleware' => 'auth.meterologists', 'prefix' => 'meterologists'], function () {

	Route::get('dashboard', 'Meterologists\HomeController@dashboard')->name('meterologistsDashboard');

	Route::get('logout', 'Meterologists\HomeController@logout')->name('meterologistsLogout');

	Route::post('weathervote', 'User\HomeController@weathervote')->name('weathervote');
	// messaging
	Route::get('messages', 'Meterologists\MessageController@index');
	/* Route::get('/messagelist/{id}', 'Meterologists\MessageController@getMessage')->name('messagelist');
	Route::post('messagechat', 'User\MessageController@sendMessage'); */
	Route::get('metrologist-list','Meterologists\HomeController@metrologist_list');
	// my profile
	Route::get('profile', 'Meterologists\ProfileController@index')->name('profile');

	Route::get('edit-profile', 'Meterologists\ProfileController@edit_profile')->name('edit_profile');

	Route::post('update-profile', 'Meterologists\ProfileController@update_profile')->name('update-profile');
	// my weather vote
	Route::get('weathervote', 'Meterologists\WeathervoteController@index')->name('weathervote');
	// my weathermayor vote
	Route::get('weathermayor', 'Meterologists\WeathermayorController@index')->name('weathermayor');

	Route::post('create_post_web', 'Meterologists\ProfileController@web_add_post')->name('create-post');

	Route::get('update-post/{id}', 'Meterologists\ProfileController@showpost')->name('update-post');

	Route::post('update-post', 'Meterologists\ProfileController@updatepost');

	Route::get('weekly-days-forcast','User\HomeController@weeklyDaysForcastMeterologists');

	Route::post('weeky-forcast','User\HomeController@weeklyForcast');

	Route::get('user-list','Meterologists\HomeController@user_list');

	Route::get('user-profile/{id}', 'Meterologists\HomeController@user_profile');

	Route::post('update_profile_image', 'API\UserController@updateProfileimageWeb');

	Route::post('public-private-option','API\UserController@profilePrivatestatusWeb');

	Route::get('challenge', 'Meterologists\ProfileController@challenge')->name('challenge'); // setting copy page

	Route::get('challengeuserlist','Meterologists\ProfileController@challengeuserlist');// metrologist copy page

	Route::post('challenge-vote-web','API\VotechallengeController@votechallengeWeb');

	Route::post('request-accept','API\FollowersController@acceptRequest');

	Route::post('request-reject','API\FollowersController@rejectRequest');

	Route::get('/messagelist/{id}', 'User\MessageController@getMessage')->name('messagelist');

	Route::post('message_chat', 'User\MessageController@MessageWeb')->name('web-chat');
   Route::get('metrologist-profile/{id}', 'Meterologists\MeterologistController@index');
   Route::post('challenge-accept','API\VotechallengeController@challengeAccept');

});
