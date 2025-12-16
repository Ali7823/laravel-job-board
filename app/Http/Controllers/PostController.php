<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogPostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // عرض كل البوستات
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('post.index', ['posts' => $posts, 'pageTitle' => 'Blog']);
    }

    // عرض صفحة إنشاء بوست جديد
    public function create()
    {
        return view('post.create', ['pageTitle' => 'Blog - Create New Post']);
    }

    // تخزين بوست جديد
    public function store(BlogPostRequest $request)
    {
        $post = new Post();
        $post->title = $request->input('title');
        $post->author = $request->input('author');
        $post->body = $request->input('body');
        $post->published = $request->has('published');
        $post->save();

        return redirect('/blog')->with('success', 'Post created successfully!');
    }

    // عرض بوست محدد
    public function show(string $id)
    {
        $post = Post::with('comments')->findOrFail($id);

        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post, 'pageTitle' => 'Blog']);
    }

    // عرض صفحة تعديل بوست
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        return view('post.edit', ['post' => $post, 'pageTitle' => 'Blog - Edit Post']);
    }

    // تحديث بوست
    public function update(BlogPostRequest $request, string $id)
    {
        $post = Post::findOrFail($id);
        $post->title = $request->input('title');
        $post->author = $request->input('author');
        $post->body = $request->input('body');
        $post->published = $request->has('published');
        $post->save();

        return redirect('/blog')->with('success', 'Post updated successfully!');
    }

    // حذف بوست
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect('/blog')->with('success', 'Post deleted successfully!');
    }
}
