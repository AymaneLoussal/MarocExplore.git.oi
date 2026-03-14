
<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['web']], function () {
    Route::get('/docs', 'App\\Http\\Controllers\\Api\\SwaggerAnnotationsController@index')->name('l5-swagger.docs');
    Route::get('/oauth2-callback', 'App\\Http\\Controllers\\Api\\SwaggerAnnotationsController@oauth2Callback')->name('l5-swagger.oauth2_callback');
});

