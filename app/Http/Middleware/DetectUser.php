<?php

namespace App\Http\Middleware;

use Closure;
use App\Libs\Common;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;
use App\Exceptions\AppException;
use Illuminate\Support\Facades\App;
use App\Constants\ConstantUtil;
use Illuminate\Support\Facades\Redis;

class DetectUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        //get user_id encrypt in jwt
        $token = $request->header('Authorization');
        if(!$token || !strlen($token)){

            throw new AppException(AppException::ERR_VALIDATION, __('common.token_is_empty'));
        }
        try{
            $token = str_replace(' ', '', $token);
            $token = str_replace('Bearer', '', $token);
            $data = JWT::decode($token, new Key(ConstantUtil::JWT_SECRET, 'HS256'));
            $userID = $data->user_id;
            $userIDVerify = Common::decrypt($data->iss, ConstantUtil::JWT_SECRET);
        }catch (\Firebase\JWT\ExpiredException $e) {
            // Token hết hạn
            throw new AppException(AppException::ERR_VALIDATION, __('common.token_expired'));
        }
        catch(\Exception $e){
            $excepClass = last(explode('\\', get_class($e)));
            throw new AppException(AppException::ERR_VALIDATION, __('common.token_invalid'));
            
        }
        $uuid = $data->uuid;
        $redisUuid = Redis::get(ConstantUtil::REDIS_LOGIN_KEY.$data->user_id);
        // if($redisUuid && $uuid != $redisUuid){
        //     throw new AppException(AppException::ERR_VALIDATION, __('common.login_other_browser'));
        // }
        if((int)$userID === (int)$userIDVerify){
            //set user_id => auto_uid
            $request->merge(['auto_uid'=>$userID]);
        }else {
            throw new AppException(AppException::ERR_AUTHENTICATE_USER, __('common.authenticate_fail'));
        }
        $n = $next($request);
        return $n;
    }
}
