<?php
namespace App\Libs;

use Firebase\JWT\JWT;
use App\Constants\ConstantUtil;
use App\Libs\Common;
use Firebase\JWT\Key;

class AppJwt{

    const ISD_TOKEN = 1;
    const ISD_REFRESH_TOKEN = 2;

    public $secret;
    public $expire;
    public $expireRefresh;

    private static $instance = null;

    function __construct()
    {
        $this->secret = ConstantUtil::JWT_SECRET;
        $this->expire = ConstantUtil::JWT_EXPIRE;
        $this->expireRefresh = ConstantUtil::JWT_EXPIRE_REFRESH;
        // $this->expire = 6000000000;
    }

    public static function getInstance(){

        if(self::$instance == null){
            self::$instance = new AppJwt();
        }
        return self::$instance;
    }

    public function create($data, $isd = self::ISD_TOKEN){
        $issuedAt   = time();
        $expire     = $issuedAt + $this->expire;
        if($isd == self::ISD_REFRESH_TOKEN){
            $expire = $issuedAt + $this->expireRefresh;
        }
        
        $defaultParams = [
            'iat'  => $issuedAt,
            'exp'  => $expire,
            "iss" => Common::encrypt($data['user_id'], $this->secret),
            "isd" => $isd, //1: token, 2: refrest token => encrypt 3DES
        ];
        $token = array_merge($data, $defaultParams);
        return JWT::encode($token, $this->secret, 'HS256');
    }
}