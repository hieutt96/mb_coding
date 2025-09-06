<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function index(Request $request){

        $models = Tag::select('id', 'name')->get();
        return self::_responseJson($models, count($models), __('common.success'));
    }
}
