<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller{

    function index(){
        //Eloqunte ORM->Get all data
        $data = Tag::all();
        //pass the data to the view
        return view('tag.index',['tags' => $data,"pageTitle" => "Tags"]);
        
    

    }
   
      

    function create(){
       $post = Tag::create([
            "title"=>"CSS",
            
        ]);

        return redirect("/tags");
    }
     function testManyToMany(){
    //     $post1 = Post::find(1);
    //     $post3 = Post::find(3);

    //     $post1 ->tags()->attach([1,3]);
    //     $post3 ->tags()->attach([1]);

    //     return response()->json(([
    //         'post1'=>$post1->tags,
    //         'post3'=>$post3->tags
    //     ]));
    $tag =Tag::find(1);
    $tag->posts()->attach([3]);
    return response()->json(([
        'tag'=>$tag->title,
        'post' => $tag->posts
    ]));



    }
}
