<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Auth::loginUsingId(2);
     dd(Auth::user());
});

Route::get('/payment', function () {
  //pagamento
  //email
});
