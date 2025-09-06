<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use App\Exceptions\AppException;

class CommentController extends Controller
{
    public function create(Request $request){

        $request->validate([
            'postId' => 'required|integer',
            'comment' => 'required|string|max:500',
            'star' => 'required|in:1,2,3,4,5',
        ]);
        $post = Post::find($request->postId);
        if(!$post){
            throw new AppException(AppException::ERR_VALIDATION, ('Input: postId khong hop le'));
        }
        $user = $this->verifyUser($request);
        $model = new Comment();
        $model->post_id = $request->postId;
        $model->comment = $request->comment;
        $model->star = $request->star;
        $model->username = $user->username;
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
        $model->save();
        return $this->_responseJson($model, 1);
    }
}
