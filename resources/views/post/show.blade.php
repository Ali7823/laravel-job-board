<x-layout :title="$pageTitle">

    <h2 class="text-2xl font-bold">{{ $post->title }}</h2>
    <p class="mt-2">{{ $post->body }}</p>
    <p class="text-sm text-gray-600 mt-1">By {{ $post->author }}</p>

    {{-- Comments --}}
    <ul class="mt-6 space-y-4">
        @forelse ($post->comments as $comment)
        <li class="p-4 bg-gray-100 rounded-md shadow-sm">
            <p>{{ $comment->content }}</p>
            <span class="text-sm text-gray-600">- {{ $comment->author }}</span>
        </li>
        @empty
        <li class="text-gray-500">No comments yet</li>
        @endforelse
    </ul>

    {{-- Add Comment --}}
    <div class="border border-gray-300 px-4 py-4 mt-6 rounded-md">
        <form action="/comment" method="POST">
            @csrf

            <input type="hidden" name="post_id" value="{{ $post->id }}">

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Your Name</label>
                    <input
                        type="text"
                        name="author"
                        value="{{ old('author') }}"
                        class="w-full rounded-md border px-3 py-2">
                    @error('author')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium">Your Comment</label>
                    <textarea
                        name="content"
                        rows="4"
                        class="w-full rounded-md border px-3 py-2">{{ old('content') }}</textarea>
                    @error('content')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Button right --}}
            <div class="mt-4 flex justify-end">
                <button
                    type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-500">
                    Add Comment
                </button>
            </div>
        </form>
    </div>

</x-layout>