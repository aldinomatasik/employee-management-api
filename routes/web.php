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

$router->group(['prefix' => 'api'], function () use ($router) {
    // Karyawan Routes
    $router->get('karyawan', 'KaryawanController@index');
    $router->get('karyawan/{id}', 'KaryawanController@show');
    $router->post('karyawan', 'KaryawanController@store');
    $router->put('karyawan/{id}', 'KaryawanController@update');
    $router->delete('karyawan/{id}', 'KaryawanController@destroy');

    // Departemen Routes
    $router->get('departemen', 'DepartemenController@index');
    $router->get('departemen/{id}', 'DepartemenController@show');
    $router->post('departemen', 'DepartemenController@store');
    $router->put('departemen/{id}', 'DepartemenController@update');
    $router->delete('departemen/{id}', 'DepartemenController@destroy');

    // Jabatan Routes
    $router->get('jabatan', 'JabatanController@index');
    $router->get('jabatan/{id}', 'JabatanController@show');
    $router->post('jabatan', 'JabatanController@store');
    $router->put('jabatan/{id}', 'JabatanController@update');
    $router->delete('jabatan/{id}', 'JabatanController@destroy');

    // Absensi Routes
    $router->get('absensi', 'AbsensiController@index');
    $router->get('absensi/{id}', 'AbsensiController@show');
    $router->post('absensi', 'AbsensiController@store');
    $router->put('absensi/{id}', 'AbsensiController@update');
    $router->delete('absensi/{id}', 'AbsensiController@destroy');

    // Gaji Routes
    $router->get('gaji', 'GajiController@index');
    $router->get('gaji/{id}', 'GajiController@show');
    $router->post('gaji', 'GajiController@store');
    $router->put('gaji/{id}', 'GajiController@update');
    $router->delete('gaji/{id}', 'GajiController@destroy');
});

