<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

// $router->get('/', function () use ($router) {
//     return $router->app->version();
// });

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

$router->get('/records/{table}', function ($table) {
    $data = DB::table($table)->get();
    return response()->json($data);
});

$router->get('/records/{table}/{id}', function ($table, $id) {
    $data = app('db')
        ->table($table)
        ->where('id', $id)
        ->first();

    if (!$data) {
        return response()->json([
            'message' => 'Data not found'
        ], 404);
    }
    return response()->json($data);
});


//Sesuai percobaan sebelumya saya batasi hanya tabel customers saja dulu
$router->post('/records/{table}', function (Request $request, $table) {

    $allowedTables = 'customers';
    if($table != $allowedTables) {
        return response()->json([
            'message' => 'Gagal!'
        ], 404);
    }

    $data = $request->only([
        'id',
        'company',
        'last_name',
        'first_name',
        'email_address',
        'job_title',
        'business_phone',
        'home_phone',
        'mobile_phone',
        'fax_number',
        'address',
        'city',
        'state_province',
        'zip_postal_code',
        'country_region',
        'web_page',
        'notes',
        'attachments'
    ]);

    app('db')->table($table)->insert($data);

    return response()->json([
        'message' => 'Data inserted successfully',
        'data' => $data
    ], 201);
});

//Route api
$router->group(['prefix' => 'api'], function () use ($router) {
    $router->post('/register', 'ApiController@register');
    $router->post('/login', 'ApiController@login');

    $router->group(['middleware' => 'auth'], function () use ($router) {
        $router->get('/me', 'ApiController@userinfo');
        $router->get('/logout', 'ApiController@logout');

        $router->get('/kategori', 'ApiController@kategoriIndex');
        $router->post('/kategori', 'ApiController@kategoriStore');
        $router->put('/kategori/{id}', 'ApiController@kategoriUpdate');
        $router->delete('/kategori/{id}', 'ApiController@kategoriDelete');

        $router->get('/dompet', 'ApiController@dompetIndex');
        $router->post('/dompet', 'ApiController@dompetStore');
        $router->put('/dompet/{id}', 'ApiController@dompetUpdate');
        $router->delete('/dompet/{id}', 'ApiController@dompetDelete');

        $router->get('/transaksi', 'ApiController@transaksiIndex');
        $router->post('/transaksi', 'ApiController@transaksiStore');
        $router->put('/transaksi/{id}', 'ApiController@transaksiUpdate');
        $router->delete('/transaksi/{id}', 'ApiController@transaksiDelete');

        $router->get('/setting', 'ApiController@setting');
        $router->post('/setting', 'ApiController@settingUpdate');
    });
});