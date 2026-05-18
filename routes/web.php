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

// Route::get('/', function () {
//    return view('welcome');
// });

Route::get('/','FirstPageController@index');


Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::resource('/users','UserController');

Route::get('/users_schools','UserController@indexSchools');
Route::get('/users_workers','UserController@indexWorkers');
Route::get('/users_roles','UserController@usersroles');
Route::post('/users_roles_attach','UserController@usersrolesattach');
Route::post('/users_roles_detach','UserController@usersrolesdetach');
Route::get('/users_no_submit','UserController@noLogin');
Route::get('/users_submit','UserController@login');

Route::resource('/roles','RoleController');

Route::get('/profile','ProfileController@edit');
Route::post('/profile','ProfileController@update');

Route::resource('/strikes','StrikeController');
Route::get('/strikes/download/{strike}','StrikeController@download');
Route::get('/strikes/receive_change/{strike}','StrikeController@receive_change');
Route::get('/strikes/strikes_noSubmit/noSubmit','StrikeController@noSubmit');
Route::get('/strikes/strikes_Submit/Submit','StrikeController@submit');
Route::get('/strikes/strikes_pososta/pososta','StrikeController@pososta');



Route::resource('/motions','MotionController');
Route::get('/motions/download/{motion}','MotionController@download');
Route::get('/motions/receive_change/{motion}','MotionController@receive_change');
Route::get('/motions/motions_noSubmit/noSubmit','MotionController@noSubmit');


Route::resource('/needs','NeedController');
Route::get('/needs/download/{need}','NeedController@download');
Route::get('/needs/receive_change/{need}','NeedController@receive_change');
Route::get('/needs/needs_noSubmit/noSubmit','NeedController@noSubmit');

Route::resource('/outsides','OutsideController');
Route::get('/outsides/download/{outside}','OutsideController@download');
Route::get('/outsides/receive_change/{outside}','OutsideController@receive_change');
Route::get('/outsides/outsides_noSubmit/noSubmit','OutsideController@noSubmit');

Route::resource('/licences','LicenceController');
Route::get('/licences/download/{licence}','LicenceController@download');
Route::get('/licences/receive_change/{licence}','LicenceController@receive_change');
Route::get('/licences/licences_noSubmit/noSubmit','LicenceController@noSubmit');



Route::resource('/managers','ManagerController');
Route::get('/managers/download/{manager}','ManagerController@download');
Route::get('/managers/receive_change/{manager}','ManagerController@receive_change');
Route::get('/managers/managers_noSubmit/noSubmit','ManagerController@noSubmit');


Route::resource('/transforms','TransformController');
Route::get('/transforms/download/{transform}','TransformController@download');
Route::get('/transforms/receive_change/{transform}','TransformController@receive_change');
Route::get('/transforms/transforms_noSubmit/noSubmit','TransformController@noSubmit');

Route::resource('/deputyTransforms','DeputyTransformController');
Route::get('/deputyTransforms/download/{deputyTransform}','DeputyTransformController@download');
Route::get('/deputyTransforms/receive_change/{deputyTransform}','DeputyTransformController@receive_change');
Route::get('/deputyTransforms/deputyTransforms_noSubmit/noSubmit','DeputyTransformController@noSubmit');

Route::resource('/overtimes','OvertimeController');
Route::get('/overtimes/download/{overtime}','OvertimeController@download');
Route::get('/overtimes/receive_change/{overtime}','OvertimeController@receive_change');
Route::get('/overtimes/ovetimes_noSubmit/noSubmit','OvertimeController@noSubmit');

Route::resource('/metathesis','MetathesiController');
Route::get('/metathesis/download/{metathesi}','MetathesiController@download');
Route::get('/metathesis/receive_change/{metathesi}','MetathesiController@receive_change');
Route::get('/metathesis/metathesis_noSubmit/noSubmit','MetathesiController@noSubmit');

Route::resource('/organikis','OrganikiController');
Route::get('/organikis/download/{organiki}','OrganikiController@download');
Route::get('/organikis/receive_change/{organiki}','OrganikiController@receive_change');
Route::get('/organikis/organikis_noSubmit/noSubmit','OrganikiController@noSubmit');

Route::resource('/apospasis','ApospasiController');
Route::get('/apospasis/download/{apospasi}','ApospasiController@download');
Route::get('/apospasis/receive_change/{apospasi}','ApospasiController@receive_change');
Route::get('/apospasis/apospasis_noSubmit/noSubmit','ApospasiController@noSubmit');

Route::resource('/enisxitikis','EnisxitikiController');
Route::get('/enisxitikis/download/{enisxitiki}','EnisxitikiController@download');
Route::get('/enisxitikis/receive_change/{enisxitiki}','EnisxitikiController@receive_change');
Route::get('/enisxitikis/enisxitikis_noSubmit/noSubmit','EnisxitikiController@noSubmit');

Route::resource('/dilosis','DilosiController');
Route::get('/dilosis/download/{dilosi}','DilosiController@download');
Route::get('/dilosis/receive_change/{dilosi}','DilosiController@receive_change');
Route::get('/dilosis/dilosis_noSubmit/noSubmit','DilosiController@noSubmit');




Route::resource('/settings','SettingController');
