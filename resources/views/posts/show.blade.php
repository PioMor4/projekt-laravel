<x-layout>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- POST -->
    <article class="bg-white rounded-lg shadow-md overflow-hidden mb-8">

        <!-- IMAGE -->
        <div class="h-96 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
            <span class="text-9xl">{{ $post->photo ?? '📝' }}</span>
        </div>

        <div class="p-8">

            <!-- META -->
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200">

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-lg font-semibold">
                        {{ strtoupper(substr($post->author ?? '??', 0, 2)) }}
                    </div>

                    <div>
                        <p class="font-semibold text-gray-900">
                            {{ $post->author ?? 'Unknown' }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Opublikowano: {{ optional($post->created_at)->format('d F Y') }}
                        </p>
                    </div>
                </div>

                <div class="ml-auto">
                    @if ($post->is_published)
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                            Opublikowany
                        </span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">
                            Szkic
                        </span>
                    @endif
                </div>

            </div>

            <!-- TITLE -->
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                {{ $post->title }}
            </h1>

            <!-- LEAD -->
            @if(!empty($post->lead))
                <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                    {{ $post->lead }}
                </p>
            @endif

            <!-- CONTENT -->
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $post->content !!}
            </div>

            <!-- TAGS (dynamic instead of static) -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600 mb-3">Tagi:</p>

                <div class="flex flex-wrap gap-2">
                    @forelse(explode(',', $post->tags ?? 'laravel,php') as $tag)
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-gray-200">
                            #{{ trim($tag) }}
                        </span>
                    @empty
                        <span class="text-gray-400 text-sm">Brak tagów</span>
                    @endforelse
                </div>
            </div>

            <!-- SHARE -->
            <div class="mt-6 flex items-center gap-4">
                <span class="text-sm text-gray-600">Udostępnij:</span>

                <a href="#" class="text-blue-600 hover:text-blue-700">Facebook</a>
                <a href="#" class="text-sky-500 hover:text-sky-600">Twitter</a>
            </div>

        </div>
    </article>

    <!-- COMMENTS -->
    <section class="bg-white rounded-lg shadow-md p-8">

        <h2 class="text-2xl font-bold text-gray-900 mb-6">
            Komentarze ({{ $comments->count() ?? 0 }})
        </h2>

        <!-- FORM (REAL ACTION READY) -->
        <div class="mb-8 pb-8 border-b border-gray-200">

            <h3 class="text-lg font-semibold text-gray-900 mb-4">Dodaj komentarz</h3>

            <form method="POST" action="{{ route('comments.store', $post->id) }}" class="space-y-4">
                @csrf

                <input type="text" name="author" required
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="Twoje imię">

                <textarea name="content" rows="4" required
                    class="w-full px-4 py-2 border rounded-lg"
                    placeholder="Komentarz..."></textarea>

                <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                    Opublikuj
                </button>
            </form>

        </div>

        <!-- COMMENTS LIST (dynamic) -->
        <div class="space-y-6">

            @forelse($comments ?? [] as $comment)
                <div class="flex gap-4">

                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center font-semibold">
                        {{ strtoupper(substr($comment->author, 0, 2)) }}
                    </div>

                    <div class="flex-1 bg-gray-50 p-4 rounded-lg">

                        <div class="flex justify-between mb-2">
                            <h4 class="font-semibold">{{ $comment->author }}</h4>
                            <span class="text-sm text-gray-500">
                                {{ $comment->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <p class="text-gray-700">
                            {{ $comment->content }}
                        </p>

                    </div>

                </div>
            @empty
                <p class="text-gray-500">Brak komentarzy.</p>
            @endforelse

        </div>

    </section>

    <!-- RELATED POSTS (dynamic fallback) -->
    <section class="mt-12">

        <h2 class="text-2xl font-bold text-gray-900 mb-6">
            Powiązane artykuły
        </h2>

        <div class="grid gap-6 md:grid-cols-3">

            @foreach($relatedPosts ?? [] as $related)

                <a href="{{ route('posts.show', $related->slug ?? $related->id) }}" class="group">

                    <article class="bg-white rounded-lg shadow-md hover:shadow-xl overflow-hidden">

                        <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-5xl">📘</span>
                        </div>

                        <div class="p-4">

                            <h3 class="font-semibold group-hover:text-indigo-600">
                                {{ $related->title }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ Str::limit(strip_tags($related->content), 60) }}
                            </p>

                        </div>

                    </article>

                </a>

            @empty
                <p class="text-gray-500">Brak powiązanych postów</p>
            @endforelse

        </div>

    </section>

</main>

</x-layout>