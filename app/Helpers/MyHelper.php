<?php 

namespace App\Helpers;

class MyHelper {

	public static function isValidBankAccount($accNumber){
		$pattern = '/^\d{3,20}$/';
		if(preg_match($pattern, $accNumber)){
			return true;
		}
		return false;
	}
	
	public static function strToSlug($str){
		$str = trim(mb_strtolower($str));
	    $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
	    $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
	    $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
	    $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
	    $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
	    $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
	    $str = preg_replace('/(đ)/', 'd', $str);
	    $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
	    $str = preg_replace('/([\s]+)/', '-', $str);
	    return $str;
	}

    public static function strToEn($str){

        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
        $str = preg_replace('/([\s]+)/', ' ', $str);
        return $str;
    }

	public static function cdn($url)
	{
        return Config::get('app.cdn_protocol') . '://' . Config::get('app.cdn_domain') . $url;   
	}

    public static function isValidPhoneNumber($phone) {
        $regs = self::getMobilePartterns();
        foreach($regs as $reg) { 
        	if (preg_match($reg, $phone))
                return true;
        }
        return false;
    }

    public static function getMobilePartterns() {

        $gpcPattern = '/^((\+|)84|0|)(9(1|4)|8(3|4|5|1|2)|88)\d{7}$/';
        $vmsPattern = '/^((\+|)84|0|)(9(0|3)|7(0|7|9|6|8)|89)\d{7}$/';
        $viettelPattern = '/^((\+|)84|0|)(9(6|7|8)|3(8|9|6|7|3|4|5|2)|8(6|8))\d{7}$/';
        $sfone = '/^((\+|)84|0|)(95|155)\d{7}$/';
        $vnm = '/^((\+|)84|0|)(92|56|58)\d{7}$/';
        $beeline = '/^((\+|)84|0|)((9|5)9)\d{7}$/';
        $normal = '/^((\+|)84|0|)\d{9,10}$/';
        $regs = [
            // 'GPC' => $gpcPattern,
            // 'VMS' => $vmsPattern,
            // 'VTL' => $viettelPattern,
            // 'SFONE' => $sfone,
            // 'VNM' => $vnm,
            // 'BEELINE' => $beeline,
            'NORMAL' => $normal,
        ];
        return $regs;
    }

    public static function refactorUserName($str){

    	return trim(preg_replace('/\s\s+/', ' ', str_replace("\n", " ", $str)));
    }

    public static function timeToTicks($time){

    	return number_format(($time * 10000000) + 621355968000000000 , 0, ".",'');
    }

    public static function ticksToTime($ticks){

    	return floor(($ticks - 621355968000000000) / 10000000);
    }

    public static function genUniqueId($l = 8){

        return substr(md5(uniqid(mt_rand(), true)), 0, $l);
    }

    //13 số
    public static function microtimeFloat()
    {
        list($usec, $sec) = explode(" ", microtime());
        return ((float)$usec + (float)$sec);
    }

    public static function getDayInWeek(){

        $result = null;
        $dayofweek = date('w');
        switch ($dayofweek) {
            case 0:
                $result = 8;
                break;
            case 1:
                $result = 2;
                break;
            case 2:
                $result = 3;
                break;
            case 3:
                $result = 4;
                break;
            case 4:
                $result = 5;
                break;
            case 5:
                $result = 6;
                break;
            case 6:
                $result = 7;
                break;
            default:
                // code...
                break;
        }
        return $result;
    }
}