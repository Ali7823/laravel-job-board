<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          //Eloqunte ORM->Get all data
        $data = Tag::paginate(10);
        //pass the data to the view
        return view('tag.index',['tags' => $data,"pageTitle" => "Tags"]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tag.create',["pageTitle" => "Create New Tag"]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $tag =Post::find($id);
        return view('tag.show',['posts' => $tag,"pageTitle" => "View Tag"]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tag =Post::find($id);
        return view('tag.show',['posts' => $tag,"pageTitle" => "View Tag"]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    // function testManyToMany(){
    //     $post1 = Post::find(1);
    //     $post3 = Post::find(3);

    //     $post1 ->tags()->attach([1,3]);
    //     $post3 ->tags()->attach([1]);

    //     return response()->json(([
    //         'post1'=>$post1->tags,
    //         'post3'=>$post3->tags
    //     ]));
   // $tag =Tag::find(1);
   // $tag->posts()->attach([3]);
   // return response()->json(([
        //'tag'=>$tag->title,
        //'post' => $tag->posts
    // ]));
}
