<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\attendantSubmit;
use App\Http\Controllers\adminController;


Route::get('/',[attendantSubmit::class,'formview']);
Route::POST('/attendantSubmit',[attendantSubmit::class,'submit']);
Route::get('/sbmt_done', function () {
    return view('sbmt_done');
});
Route::get('/admin',[adminController::class,'adminview']);
Route::get('/deleteAttendant/{id}',[adminController::class,'deleteAttendant']);
Route::POST('/updateAttendant/{id}',[adminController::class,'updateAttendant']);

Route::get('/admin/export/excel', [adminController::class, 'exportExcel']);
Route::get('/admin/export/pdf', [adminController::class, 'exportPdf']);