<x-layout :title="$pageTitle">
    <h2>Tag : {{ $tag->title }}</h2>

    <h3>Related Posts</h3>
    <ul>
        @forelse ($tag->post as $post)
        <li>
            <strong>{{ $post->title }}</strong>
            <p>author:{{ $post->author }}</p>
            <a href="{{ route('blog.show',post->id) }}">View full post" </a>
        </li>

    @empty
    <p> No related post found for this comment</p>
    @endforelse
       </ul>

</x-layout>