<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsDetailController extends Controller
{
    public function index($id){
       
        $NewDetail = News::orderBy('id','desc')->where('id',$id)->first();
        $NewDetail -> views = $NewDetail -> views +1;
        $NewDetail -> save();
            return view('news-detail',compact('NewDetail'));
       
    }
}
