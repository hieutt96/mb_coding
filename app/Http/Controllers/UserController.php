<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Services\UserService;

class UserController extends Controller
{
    public function info(Request $request){

        // $auto_uid = $request->auto_uid;
        // $user = User::where('id', $auto_uid)->first();
        // return $this->_responseJson($user, 1);
        $user = $this->verifyUser($request);
        return $this->_responseJson($user, 1);
    }

    public function postView(Request $request){

        $user = $this->verifyUser($request);
        $data = UserService::getInstance()->postView($user);
        return $this->_responseJson($data, 1);
    }

    public function search(Request $request){

        $request->validate([
            'title' => 'required_without_all:date,tag|string|max:255',
            'date'  => 'required_without_all:title,tag|date_format:Y-m-d',
            'tag'   => 'required_without_all:title,date|string|max:50',
            'pageSize' => 'required_without_all|integer|min:1',
            'pageNumber' => 'required_without_all|integer|min:1',
        ]);
        $user = $this->verifyUser($request);
        $title = $request->title;
        $date = $request->date;
        $tag = $request->tag;
        $pageSize = $request->pageSize;
        $pageNumber = $request->pageNumber;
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
        $models = $models->withAvg('comments', 'star')->orderBy('comments_avg_star', 'desc');
        $count = $models->count();
        $models = $models->limit($pageSize)->offset($pageSize*($pageNumber - 1))->get();
        return $this->_responseJson($models, $count);
    }
}
