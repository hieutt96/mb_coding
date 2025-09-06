<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Exceptions\AppException;
use App\Models\User;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function _responseJson($data, $count = 0, $message = '')
    {   
        if(!$message){
            $message = __('common.success');
        }
        return response()->json([
            'code'=>AppException::ERR_NONE,
            'message'=> $message,
            'count'=>$count,
            'data'=>$data,
        ]);
    }

    public function verifyUser($request){
        $user = User::where('id', $request->auto_uid)->first();
        if(empty($user)){
            throw new AppException(AppException::ERR_USER_NOT_FOUND, __('user.not_found'));
            
        }
        return $user;
    }
}
