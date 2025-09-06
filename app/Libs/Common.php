<?php
namespace App\Libs;

class Common{
    
    public static function encrypt($str, $key){
        $iv = substr(hash('sha256', $key), 0, 16);
        return openssl_encrypt ($str, 'aes-256-cbc', $key, 0, $iv);
    }

    public static function decrypt($str, $key){
        $iv = substr(hash('sha256', $key), 0, 16);
        return openssl_decrypt ($str, 'aes-256-cbc', $key, 0, $iv);
    }
}