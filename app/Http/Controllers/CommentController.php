<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller{

    function index(){
        //Eloqunte ORM->Get all data
        $data = Comment::all();
        //pass the data to the view
        return view('comment.index',['Comments' => $data,"pageTitle" => "Blog"]);
    }
        
    

    
  

    function create(){
    // Comment::create([
            
            //"author"=>"ali",
           // 'content'=>"this is another test conrent",
            //"post_id"=>4,
       // ]);
      Comment::factory(5)->create();
        return redirect("/comments");
    }
}
