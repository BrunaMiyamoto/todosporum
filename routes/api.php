<?php

use App\Http\Controllers\Api\AprendaApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PostagemApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Autenticação tradicional
Route::post('/login', [AuthApiController::class, 'login']);

// Autenticação Firebase

Route::post('/firebase-login', [AuthApiController::class, 'firebaseLogin']);
// Cadastro Firebase
Route::post('/firebase-register', [AuthApiController::class, 'firebaseRegister']);

// Logout protegido
Route::post('/logout', [AuthApiController::class, 'logout'])
    ->middleware('auth:sanctum');

// Postagens: criação, edição e exclusão protegidas
Route::apiResource('postagens', PostagemApiController::class)
    ->except(['index', 'show'])
    ->middleware('auth:sanctum');

// Postagens: consulta pública
Route::apiResource('postagens', PostagemApiController::class)
    ->only(['index', 'show']);



Route::apiResource('aprendasobre', AprendaApiController::class)
    ->only(['index', 'show']);
Route::apiResource('aprendasobre', AprendaApiController::class)
    ->except(['index', 'show'])
    ->middleware('auth:sanctum');