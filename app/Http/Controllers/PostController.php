<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;
use App\Models\PostTag;
use App\Models\Comment;
use App\Services\UserService;
use App\Services\PostService;
use App\Exceptions\AppException;
use Log;

class PostController extends Controller
{
    public function create(Request $request){

        $request->validate([
            'title' => 'required|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'file' => 'required|file|mimes:docx,pdf,jpeg,png,jpg,gif|max:10240',
            'sharing' => 'required|in:1,2,3',
            'tags' => 'required|string',
        ]);
        $tags = explode(',', $request->input('tags'));
        // dd($tags);
        if (is_array($request->file('file'))) {
            throw new AppException(AppException::ERR_VALIDATION, ('Chỉ được upload đúng 1 file'));
        }
        //validate tag
        $countTag = Tag::whereIn('name', $tags)->count();
        if($countTag != count($tags)){

            throw new AppException(AppException::ERR_VALIDATION, 'Thẻ tag không hợp lệ');
        }
        $user = $this->verifyUser($request);
        $storePath = 'storage/';
        $fileName = uniqid().'.'.$request->file('file')->getClientOriginalExtension();
        $extension = $request->file('file')->getClientOriginalExtension();
        $originalName = $request->file('file')->getClientOriginalName();
        $path = $storePath.$fileName;
        $aiContent = '';
        try{
            $aiContent = PostService::getInstance()->getSummaryFile($request->file);
        }catch(\Exception $e){
            Log::info(json_encode($e));
        }
        

        $request->file('file')->move($storePath, $fileName);

        $model = new Post();
        $model->title = $request->title;
        $model->file_name = $fileName;
        $model->file_name_original = $originalName;
        $model->path = $path;
        
        $model->short_description = $aiContent ? mb_substr($aiContent, 0, 500) : $request->short_description;
        $model->sharing = $request->sharing;
        $model->group_id = $user->group_id;
        $model->username = $user->username;
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
        $model->save();
        // dd($tags);
        foreach ($tags as $key => $value) {
            // Log::info($tag);
            $tag = new PostTag();
            $tag->post_id = $model->id;
            $tag->tag_name = $value;
            $tag->save();
        }
        return $this->_responseJson($model, 1);
    }

    public function detail(Request $request){

        $request->validate([
            'postId' => 'required|integer'
        ]);
        $user = $this->verifyUser($request);
        $model = Post::where('id', $request->postId)->with('comments')->with('tags')->withSum('comments', 'star')->first();
        if(!$model){
            throw new AppException(AppException::ERR_VALIDATION, ('Tai lieu khong ton tai'));
        }
        UserService::getInstance()->validateViewPost($user, $model);
        return $this->_responseJson($model, 1);
    }

    public function comments(Request $request){

        $request->validate([
            'postId' => 'required|integer'
        ]);
        $user = $this->verifyUser($request);
        // $model = Post::where('id', $request->postId)->with('comments')->with('tags')->withSum('comments', 'star')->first();
        // if(!$model){
        //     throw new AppException(AppException::ERR_VALIDATION, ('Tai lieu khong ton tai'));
        // }
        // UserService::getInstance()->validateViewPost($user, $model);
        $comments = Comment::where('post_id', $request->postId)->get();
        return $this->_responseJson($comments, 1);
    }

    public function edit(Request $request){

        $request->validate([
            'postId' => 'required|integer',
            'title' => 'required|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'file' => 'nullable|file|mimes:docx,pdf,jpeg,png,jpg,gif|max:10240',
            'sharing' => 'required|in:1,2,3',
            'tags' => 'required|string',
        ]);
        $user = $this->verifyUser($request);
        $model = Post::where('id', $request->postId)->where('username', $user->username)->first();
        if(!$model){
            throw new AppException(AppException::ERR_VALIDATION, ('Tai lieu khong ton tai hoac ban khong co quyen'));
        }
        $tags = explode(',', $request->input('tags'));
        if($request->hasFile('file')){
            if (is_array($request->file('file'))) {
                throw new AppException(AppException::ERR_VALIDATION, ('Chỉ được upload đúng 1 file'));
            }
        }
        
        //validate tag
        $countTag = Tag::whereIn('name', $tags)->count();
        if($countTag != count($tags)){

            throw new AppException(AppException::ERR_VALIDATION, 'Thẻ tag không hợp lệ');
        }
        $aiContent = '';
        if($request->hasFile('file')){
            $storePath = 'storage/';
            $fileName = uniqid().'.'.$request->file('file')->getClientOriginalExtension();
            $originalName = $request->file('file')->getClientOriginalName();
            $path = $storePath.$fileName;
            $request->file('file')->move($storePath, $fileName);
            try{
                $aiContent = PostService::getInstance()->getSummaryFile($request->file);
            }catch(\Exception $e){

            }
        }

        $model->title = $request->title;
        if($request->hasFile('file')){
            $model->file_name = $fileName;
            $model->file_name_original = $originalName;
            $model->path = $path;
        }
        $model->short_description = $aiContent ? mb_substr($aiContent, 0, 500) : $request->short_description;
        $model->sharing = $request->sharing;
        $model->group_id = $user->group_id;
        $model->username = $user->username;
        $model->updated_at = date('Y-m-d H:i:s');
        $model->save();
        // dd($tags);
        $model->tags()->delete();
        foreach ($tags as $key => $value) {
            // Log::info($tag);
            $tag = new PostTag();
            $tag->post_id = $model->id;
            $tag->tag_name = $value;
            $tag->save();
        }
        return $this->_responseJson($model, 1);
    }

    public function ai(Request $request){

        $request->validate([
            'file' => 'required|file|mimes:docx,pdf,jpeg,png,jpg,gif|max:10240',
        ]);
        $content = PostService::getInstance()->getSummaryFile($request->file);
        return $this->_responseJson($content, 1);
    }
}
