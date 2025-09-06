<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Helpers\MyHelper;
use App\Models\User;
use App\Constants\ConstantUtil;
use App\Libs\AppJwt;
use Auth;
use Illuminate\Support\Facades\Redis;
use App\Exceptions\AppException;
use App\Services\UserService;
use App\Libs\Common;
use App\Models\Group;

class LoginController extends Controller
{
    public function register(Request $request){

        $request->validate([
            'username' => 'required|unique:users,username|regex:/^[A-Za-z0-9]+$/|max:25',
            'groupId' => 'required|integer',
            'password' => 'required|string|min:6|max:40'
        ]);
        $group = Group::find($request->groupId);
        if(!$group){
            throw new AppException(AppException::ERR_VALIDATION, __('common.group_is_not_exist'));
        }
        $user = new User();
        $user->username = MyHelper::strToEn(trim($request->username));
        $user->password = Hash::make($request->password);
        $user->group_id = $request->groupId;
        DB::beginTransaction();
        try{
            $user->save();
            DB::commit();
        }catch(Exception $e){

            DB::rollback();
            throw new AppException(AppException::ERR_SYSTEM, __('common.system.error'));
        }
        return self::_responseJson($user, 1, __('common.success'));
    }

    public function login(Request $request){

        $request->validate([
            'username'=>'required|string',
            'password'=>'required|string',
        ]);
        
        // DB::connection()->enableQueryLog();
        if(Auth::attempt(['username' => $request->username, 'password' => $request->password])){

            $user = Auth::user();
            $uuid = Str::uuid();
            $data = $this->makeLoginResponse($user, $uuid);
            Redis::set(ConstantUtil::REDIS_LOGIN_KEY.$user->id, $uuid);
            return $this->_responseJson($data, 1);
        }
        throw new AppException(AppException::ERR_LOGIN_FAIL, __('common.login_invalid'));
    }

    public function makeLoginResponse($user, $uuid){
        $data = [
            'user_id'=>$user->id,
            'name'=>$user->name,
            'username'=>$user->username,
            'email'=>$user->email
        ];
        $model = new AppJwt();
        $data['token']= $model->create(array_merge($data, ['uuid' => $uuid]));
        $data['refresh_token']= $model->create($data, AppJwt::ISD_REFRESH_TOKEN);
        $data['expires_in'] = ConstantUtil::JWT_EXPIRE;
        return $data;
    }

    public function refreshToken(Request $request){

        $request->validate([
            'refresh_token' => 'required',
        ]);
        //decode refresh token
        $data = UserService::getInstance()->detectUser($request->refresh_token);
        $userID = $data->user_id;
        try{
            $userIDVerify = Common::decrypt($data->iss, ConstantUtil::JWT_SECRET);
        }catch(\Exception $e){
            throw new AppException(AppException::ERR_SYSTEM, __('common.bad_signature'));
        }
        
        if($userID != $userIDVerify){

            throw new AppException(AppException::ERR_AUTHENTICATE_USER, __('auth.failed'));
        }
        $user = User::find($userID);
        if(!empty($user)){
            $uuid = Str::uuid();
            Redis::set(ConstantUtil::REDIS_LOGIN_KEY.$user->id, $uuid);
            $data = [
                'user_id'=>$user->id,
                'name'=>$user->name,
                'username'=>$user->username,
                'email'=>$user->email
            ];
            $model = new AppJwt();
            $data['token']= $model->create(array_merge($data, ['uuid' => $uuid]));
            $data['refresh_token']= $model->create($data, AppJwt::ISD_REFRESH_TOKEN);
            $data['expires_in'] = ConstantUtil::JWT_EXPIRE;
            return $data;
        }
        throw new AppException(AppException::ERR_USER_NOT_FOUND, __('auth.not_found'));
    }
}
