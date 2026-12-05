<?php

namespace App\Http\Controllers\Frontend;

//use App\Http\Controllers\Controller;

use App\Models\Advertise;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class PageController extends BaseController
{

    public function home(){
         $article = Article::latest('id')->first();
        return view("frontend.home",compact('article'));
    }

    public function category($slug){
        $category=Category::where("slug" ,$slug)->first();
        $articles=$category->articles()->latest('id')->get();
        $advertises=Advertise::where("expiry_date", ">=", today())->get();
        return view("frontend.category",compact('category','articles','advertises'));
    }

    public function article($slug){
       $article=Article::where('slug', $slug)->firstOrFail();
        $advertises=Advertise::where("expiry_date",">=",today())->get();
        return view('frontend.article', compact('advertises','article'));
    }

    public function search(Request $request){
        $query=$request->q;
        $articles=Article::where('title','like' ,"%$query%")->latest()->get();
        $advertises=Advertise::where("expiry_date",">=",today())->get();
        return view("frontend.search",compact("advertises","articles","query"));
    }
}
