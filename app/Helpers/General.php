<?php 
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

function get_default_lang(){
    return Config::get('app.locale');
}

function getrtl(){

     return app() -> getLocale() == 'ar' ? '-rtl' : '';
}

function getFolderCss(){

     return app() -> getLocale() == 'ar' ? 'css-rtl' : 'css';
}

function getFolderJs(){

    return app() -> getLocale() == 'ar' ? 'js-rtl' : 'js';
}