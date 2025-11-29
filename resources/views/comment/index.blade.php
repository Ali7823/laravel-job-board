<x-layout :title="$pageTitle">
    <h2>Comments Exploring (testing)</h2>
    @foreach ($Comments as $comment )
    <h2 class="text-2xl">{{ $comment -> content  }}</h2>
    <p>{{ $comment -> author }}</p>
        <a href="/blog"{{ $comment->post->id }}>{{ $comment -> post->title }}</p>

    
    @endforeach

</x-layout>