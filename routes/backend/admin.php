<?php

use Illuminate\Support\Facades\Route;


Route::any('/admin', ['as' => 'login', 'uses' => 'Admin\AuthController@loginPage'])->middleware('guest');

Route::post('/admin/login', ['uses' => 'Admin\AuthController@login'])->name("Admin.Login");
Route::any('/admin/logout', ['uses' => 'Admin\AuthController@logout'])->name("Admin.Logout");

Route::get('/admin/forgot_password', ['uses' => 'Admin\AuthController@forgotPassword'])->name("Admin.ForgotPassword");
Route::post('/admin/forgot_password', ['uses' => 'Admin\AuthController@saveForgotPassword'])->name("Admin.SaveForgotPassword");
Route::get('/admin/change_password', ['uses' => 'Admin\AuthController@changePassword'])->name("Admin.ChangePassword");
Route::any('/admin/change_password', 'Admin\AuthController@saveChangePassword')->name('Admin.SaveChangePassword');
Route::get('/admin/password/{token}', 'Admin\AuthController@resetPasswordByToken')->name('Admin.resetPasswordByToken');

Route::group([
    'prefix' => 'admin',
    'as' => 'Admin.',
    'middleware' => ['is_admin']
], function () {

    Route::get('/dashboard', 'Admin\AuthController@index')->name('Dashboard');
    Route::any('/profile', 'Admin\AdminController@profile')->name('Profile');
    Route::any('/get-profile', 'Admin\AdminController@getProfile')->name('Get.Profile');
    Route::post('/update-profile', 'Admin\AdminController@updateProfile')->name('Update.Profile');
    Route::any('/change-password', 'Admin\AdminController@changePasswordView')->name('Change.Password.Form');
    Route::post('/change-password', 'Admin\AdminController@changePassword')->name('Change.Password');

    // Users Route

    Route::any('/users-list', 'Admin\UsersController@index')->name('Users.List');
    Route::any('/delete-user/{id}', 'Admin\UsersController@deleteUser')->name('Delete.User');
    Route::get('users-active/{id}', 'Admin\UsersController@userActive')->name('Active.User');
    Route::get('users-deactive/{id}', 'Admin\UsersController@userDeactive')->name('Deactive.User');

    // Meteorologists Route

    Route::get('meteorologists_list','Admin\MeteorologistsController@meteorologistsList')->name('Meteorologists.Lists');
    Route::get('delete_meteorologist/{id}','Admin\MeteorologistsController@deleteMeteorologist')->name('Delete.Meteorologists');

    Route::get('meteorologists-active/{id}', 'Admin\MeteorologistsController@meteorologistsActive')->name('Active.Meteorologists');
    Route::get('meteorologists-deactive/{id}', 'Admin\MeteorologistsController@meteorologistsDeactive')->name('Deactive.Meteorologists');

    Route::get('meteorologists-approve/{id}', 'Admin\MeteorologistsController@meteorologistsApprove')->name('Approve.Meteorologists');
    Route::get('meteorologists-inapprove/{id}', 'Admin\MeteorologistsController@meteorologistsInapprove')->name('Inapprove.Meteorologists');


     // Month Mayor Route

    Route::get('month_mayor_list','Admin\MonthMayorController@monthMayorList')->name('MonthMayor.Lists');
    Route::get('delete_month_mayor/{id}','Admin\MonthMayorController@deleteMonthMayor')->name('Delete.MonthMayor');

 
    // My Vote Route101481138064

    Route::get('user_vote_list/{id}','Admin\MyVoteController@userVoteList')->name('Vote.Lists');
    Route::get('delete_user_vote/{id}','Admin\MyVoteController@deleteUserVote')->name('Delete.UserVote');

    Route::get('meteorologist_vote_list/{id}','Admin\MyVoteController@meteorologistVoteList')->name('Meteorologist.Vote.Lists');
    Route::get('delete_meteorologist_vote/{id}','Admin\MyVoteController@deleteMeteorologistVote')->name('Delete.MeteorologistVote');


// Post Management Route

    Route::get('post_list','Admin\PostManagementController@postList')->name('Post.Lists');
    Route::get('delete_post/{id}','Admin\PostManagementController@deletePost')->name('Delete.Post');

    Route::get('post-active/{id}', 'Admin\PostManagementController@postActive')->name('Active.Post');
    Route::get('post-deactive/{id}', 'Admin\PostManagementController@postDeactive')->name('Deactive.Post');
    

// Contact Us Route

    Route::get('contact_us','Admin\ContactUsController@contactUs')->name('ContactUs.Lists');
    Route::get('delete_contact/{id}','Admin\ContactUsController@deleteContact')->name('Delete.ContactUs');


    // Terms and Conditions Route

    Route::get('term_and_condition_list','Admin\TermAndConditionController@termConditionList')->name('TermCondition.Lists');
    Route::get('/add_term_and_condition' , 'Admin\TermAndConditionController@addtermConditionForm')->name('Add.TermCondition.Form');
    Route::post('/add_term_and_condition' , 'Admin\TermAndConditionController@addtermCondition')->name('Add.TermCondition');
    Route::get('/edit_term_and_condition/{id}' , 'Admin\TermAndConditionController@editTermCondition')->name('Edit.TermCondition');
    Route::post('/update_term_and_condition', 'Admin\TermAndConditionController@updateTermCondition')->name('Update.TermCondition');
    Route::get('delete_term_and_condition/{id}','Admin\TermAndConditionController@deleteTermCondition')->name('Delete.TermCondition');

    Route::get('term_and_condition_active/{id}', 'Admin\TermAndConditionController@termConditionActive')->name('Active.TermCondition');
    Route::get('term_and_condition_deactive/{id}', 'Admin\TermAndConditionController@termConditionDeactive')->name('Deactive.TermCondition');


    // Privacy and Policy Route

    Route::get('privacy_and_policy_list','Admin\PrivacPolicyController@privacyPolicyList')->name('PrivacyPolicy.Lists');
    Route::get('/add_privacy_and_policy' , 'Admin\PrivacPolicyController@addPrivacyPolicyForm')->name('Add.PrivacyPolicy.Form');
    Route::post('/add_privacy_and_policy' , 'Admin\PrivacPolicyController@addPrivacyPolicy')->name('Add.PrivacyPolicy');
    Route::get('/edit_privacy_and_policy/{id}' , 'Admin\PrivacPolicyController@editPrivacyPolicy')->name('Edit.PrivacyPolicy');
    Route::post('/update_privacy_and_policy', 'Admin\PrivacPolicyController@updatePrivacyPolicy')->name('Update.PrivacyPolicy');
    Route::get('delete_privacy_and_policy/{id}','Admin\PrivacPolicyController@deletePrivacyPolicy')->name('Delete.PrivacyPolicy');

    Route::get('privacy_and_policy_active/{id}', 'Admin\PrivacPolicyController@privacyPolicyActive')->name('Active.PrivacyPolicy');
    Route::get('privacy_and_policy_deactive/{id}', 'Admin\PrivacPolicyController@privacyPolicyDeactive')->name('Deactive.PrivacyPolicy');


    // Gallery Route

    Route::get('gallery_list','Admin\GalleryController@galleryList')->name('Gallery.Lists');
    Route::get('/add_gallery' , 'Admin\GalleryController@addGalleryForm')->name('Add.Gallery.Form');
    Route::post('/add_gallery' , 'Admin\GalleryController@addGallery')->name('Add.Gallery');
    Route::get('/edit_gallery/{id}' , 'Admin\GalleryController@editGallery')->name('Edit.Gallery');
    Route::post('/update_gallery', 'Admin\GalleryController@updateGallery')->name('Update.Gallery');
    Route::get('delete_gallery/{id}','Admin\GalleryController@deleteGallery')->name('Delete.Gallery');
    Route::get('gallery_active/{id}', 'Admin\GalleryController@galleryActive')->name('Active.Gallery');
    Route::get('gallery_deactive/{id}', 'Admin\GalleryController@galleryDeactive')->name('Deactive.Gallery');


    // About Us Route

    Route::get('about_list','Admin\AboutController@aboutList')->name('About.Lists');
    Route::get('/add_about' , 'Admin\AboutController@addAboutForm')->name('Add.About.Form');
    Route::post('/add_about' , 'Admin\AboutController@addAbout')->name('Add.About');
    Route::get('/edit_about/{id}' , 'Admin\AboutController@editAbout')->name('Edit.About');
    Route::post('/update_about', 'Admin\AboutController@updateAbout')->name('Update.About');
    Route::get('delete_about/{id}','Admin\AboutController@deleteAbout')->name('Delete.About');

    Route::get('about_active/{id}', 'Admin\AboutController@aboutActive')->name('Active.About');
    Route::get('about_deactive/{id}', 'Admin\AboutController@aboutDeactive')->name('Deactive.About');


    // Our Network Route

    Route::get('our_network_list','Admin\OurNetworkController@ourNetworkList')->name('OurNetwork.Lists');
    Route::get('/add_our_network' , 'Admin\OurNetworkController@ourNetworkForm')->name('Add.OurNetwork.Form');
    Route::post('/add_our_network' , 'Admin\OurNetworkController@addOurNetwork')->name('Add.OurNetwork');
     Route::get('/edit_our_network/{id}' , 'Admin\OurNetworkController@editOurNetwork')->name('Edit.OurNetwork');
    Route::post('/update_our_network', 'Admin\OurNetworkController@updateOurNetwork')->name('Update.OurNetwork');
    Route::get('delete_our_network/{id}','Admin\OurNetworkController@deleteOurNetwork')->name('Delete.OurNetwork');
    Route::get('our_network_active/{id}', 'Admin\OurNetworkController@ourNetworkActive')->name('Active.OurNetwork');
    Route::get('our_network_deactive/{id}', 'Admin\OurNetworkController@ourNetworkDeactive')->name('Deactive.OurNetwork');

     // Information Route

    Route::get('information_list','Admin\InformationController@informationList')->name('Information.Lists');
    Route::get('/add_information' , 'Admin\InformationController@informationForm')->name('Add.Information.Form');
    Route::post('/add_information' , 'Admin\InformationController@addInformation')->name('Add.Information');
    Route::get('/edit_information/{id}' , 'Admin\InformationController@editInformation')->name('Edit.Information');
    Route::post('/update_information', 'Admin\InformationController@updateInformation')->name('Update.Information');
    Route::get('delete_information/{id}','Admin\InformationController@deleteInformation')->name('Delete.Information');
    Route::get('information_active/{id}', 'Admin\InformationController@informationActive')->name('Active.Information');
    Route::get('information_deactive/{id}', 'Admin\InformationController@informationDeactive')->name('Deactive.Information');

    Route::get('page_content', 'Admin\InformationController@pageContentForm')->name('page.content');
    Route::post('/add_page_content' , 'Admin\InformationController@addPageContent')->name('Add.PageContent');
    Route::get('page_content_list','Admin\InformationController@PageContentList')->name('page.content.lists');
    Route::get('edit_page_content_form/{id}','Admin\InformationController@PageContentEditForm')->name('page.content.edit.form');
    Route::post('/edit_page_content' , 'Admin\InformationController@PageContentEdit')->name('page.content.edit');
    // Alert Route

   Route::get('weather_alert_list','Admin\WeatherAlertController@alertList')->name('WeatherAlert.Lists');
   Route::get('delete_alert/{id}','Admin\WeatherAlertController@deleteAlert')->name('Delete.WeatherAlert');
});



                        

