<?php 

namespace App\Services;
use App\Exceptions\AppException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;
use App\Constants\ConstantUtil;
use Illuminate\Support\Facades\Redis;
use App\Models\Post;
use App\Models\User;

class UserService{

	public static $instance;

	public static function getInstance(){

		if(self::$instance == null){

			self::$instance = new UserService();
		}
		return self::$instance;
	}

	public function detectUser($refreshToken){

		try{
            $data = JWT::decode($refreshToken, new Key(ConstantUtil::JWT_SECRET, 'HS256'));
            return $data;
        }catch(\Exception $e){
            Log::info($e);
            $excepClass = last(explode('\\', get_class($e)));

            if(in_array($excepClass, ['ExpiredException'])){
                throw new AppException(AppException::ERR_REFRESH_TOKEN_EXPIRED, __('common.refresh_token_expired'));
            }else {
                throw new AppException(AppException::ERR_REFRESH_TOKEN_INVALID, __('common.refresh_token_invalid'));
            }
        }
	}

	public function validateViewPost($user, $post){

		//mac dinh postId hop le
		if($post->sharing == Post::GROUP){
			$createdBy = User::where('username', $post->username)->first();
			if($user->group_id != $post->group_id){
				throw new AppException(AppException::ERR_VALIDATION, ('Bạn không cùng group để view file này'));
			}
		}
		if($post->sharing == Post::PRI){
			//check la ng viet moi co quyen
			if($user->username != $post->username){
				throw new AppException(AppException::ERR_VALIDATION, ('Bạn không có quyen view file này'));
			}
		}
	}

	public function postView($user){

        $data = [];
        $myLatest = Post::where('username', $user->username)->orderBy('created_at', 'desc')->with('tags')->limit(10)->offset(0)->get();
        $latest = Post::where('sharing', Post::PUB)->with('tags')->orderBy('created_at', 'desc')->limit(10)->offset(0)->get();
        $feature = Post::where(function($query) use ($user){
            $query->where('sharing', Post::PUB)->orWhere(function($query) use ($user){
                $query->where('sharing', Post::GROUP)->where('group_id', $user->group_id);
            });
        })->with('tags')->withAvg('comments', 'star')->orderBy('comments_avg_star', 'desc')->get();
        $data['latest'] = $latest;
        $data['myLatest'] = $myLatest;
        $data['feature'] = $feature;
        return $data;
    }

    public function search($user, $title, $date, $tag, $pageSize, $pageNumber){

    	$models = new Post();
        $models = $models->where(function($query) use ($user){
            $query->where('sharing', Post::PUB)->orWhere(function($query) use ($user){
                $query->where('sharing', Post::GROUP)->where('group_id', $user->group_id);
            });
        })->with('tags');
        if($title){
        	$models = $models->where('title', 'like', '%'.$title.'%');
        }
        if($date){
        	$models = $models->whereDate('created_at', $date);
        }
        if($tag){
        	$models = $models->whereHas('tags', function($query) use($tag){
        		$query->where('tag_name', 'like', '%'.$tag.'%');
        	});
        }
        $models = $models->withAvg('comments', 'star')->orderBy('comments_avg_star', 'desc')->limit($pageSize)->offset($pageSize*($pageNumber - 1))->get();
        return $models;
    }
}