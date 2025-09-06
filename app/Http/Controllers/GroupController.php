<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;

class GroupController extends Controller
{
    public function index(Request $request){

        $models = Group::select('id', 'name')->get();
        return self::_responseJson($models, count($models), __('common.success'));
    }
}
