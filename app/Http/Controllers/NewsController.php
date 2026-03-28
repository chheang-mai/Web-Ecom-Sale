<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class NewsController extends Controller
{
    public function index(){

        $latestNews = News::orderBy('id','desc')->limit(4)->get();
        $mostViewNews = News::orderBy('views','desc')->limit(4)->get();
        return view('news',compact('latestNews','mostViewNews'));
    }
}
