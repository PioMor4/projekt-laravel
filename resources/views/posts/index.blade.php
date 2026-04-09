<x-layout>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Najnowsze Posty</h2>
            <p class="mt-2 text-gray-600">Odkryj najnowsze artykuły z świata programowania</p>
        </div>

        <!-- FILTER FORM -->
        <form method="GET" action="{{ route('posts.index') }}" class="mb-6 flex flex-col sm:flex-row gap-4">

            <!-- SEARCH -->
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Szukaj postów..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                >
            </div>

            <!-- CATEGORY + SORT (JEDNO OKIENKO) -->
            <select
                name="filter"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            >
                <option value="">Wszystkie</option>

                <optgroup label="Kategorie">
                    <option value="Laravel" {{ request('filter') == 'Laravel' ? 'selected' : '' }}>
                        Laravel
                    </option>
                    <option value="React" {{ request('filter') == 'React' ? 'selected' : '' }}>
                        React
                    </option>
                    <option value="AI & Copilot" {{ request('filter') == 'AI & Copilot' ? 'selected' : '' }}>
                        AI & Copilot
                    </option>
                </optgroup>

                <optgroup label="Sortowanie">
                    <option value="desc" {{ request('filter', 'desc') == 'desc' ? 'selected' : '' }}>
                        Najnowsze
                    </option>
                    <option value="asc" {{ request('filter') == 'asc' ? 'selected' : '' }}>
                        Najstarsze
                    </option>
                </optgroup>
            </select>

            <!-- BUTTON -->
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Filtruj
            </button>
        </form>

        <!-- POSTS GRID -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse ($posts as $post)
                <article class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">

                    <div class="h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                        <span class="text-6xl">{{ $post->photo ?? '📝' }}</span>
                    </div>

                    <div class="p-6">

                        <!-- STATUS -->
                        <div class="flex items-center gap-2 mb-3">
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

                        <!-- TITLE -->
                        <h3 class="text-xl font-bold text-gray-900 mb-2 hover:text-indigo-600">
                            <a href="{{ route('posts.show', $post->slug ?? $post->id) }}">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <!-- LEAD -->
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ $post->lead ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 150) }}
                        </p>

                        <!-- FOOTER -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">

                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-sm font-semibold">
                                    {{ strtoupper(substr($post->author ?? '??', 0, 2)) }}
                                </div>
                                <span class="text-sm text-gray-700 font-medium">
                                    {{ $post->author ?? 'Unknown' }}
                                </span>
                            </div>

                            <span class="text-sm text-gray-500">
                                {{ optional($post->created_at)->diffForHumans() }}
                            </span>

                        </div>

                    </div>
                </article>

            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Brak postów do wyświetlenia.</p>
                    <a href="/posts/create" class="text-indigo-600 hover:text-indigo-700 font-medium mt-2 inline-block">
                        Dodaj pierwszy post
                    </a>
                </div>
            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-8">
            {{ $posts->links() }}
        </div>

    </main>
</x-layout>