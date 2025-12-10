<x-layout :title="$pageTitle">
    <h2>Comment by {{ $comment->auther }}</h2>
    <p> {{ $comment->content }}</p>

    @if ($comment->post)
    <h3>Related Post</h3>
    <ul>
        <li>
            <strong>{{ $comment->post->title }}</strong>
            <p>{{ $comment->post->body }}</p>
            <p>author:{{ $comment->post->author }}</p>
            <a href="{{ route('blog.show',$comment->post->id) }}">View full post" </a>
        </li>
    </ul>

    @else
    <p> No related post found for this comment</p>
    @endif
   
</x-layout>