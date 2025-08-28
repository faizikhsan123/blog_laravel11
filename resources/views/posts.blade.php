<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-sm text-center lg:mb-1 mb-3">
                <h2 class="mb-4 text-3xl lg:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">Our
                    Blog</h2>
                <p class="font-light text-gray-500 sm:text-xl dark:text-gray-400">
                    We use an agile approach to test assumptions and connect with the needs of your audience early and
                    often.
                </p>
            </div>
            <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-10 lg:px-6">
                <div class="mx-auto max-w-screen-md sm:text-center mb-12">

                    <form action="/posts" method="GET">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if (request('author'))
                            <input type="hidden" name="author" value="{{ request('author') }}">
                        @endif
                        <div class="items-center mx-auto mb-3 space-y-4 max-w-screen-sm sm:flex sm:space-y-0">
                            <div class="relative w-full">
                                <label for="search"
                                    class="hidden mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Search
                                    Post</label>
                                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                        viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                    </svg>
                                </div>
                                <input
                                    class="block p-3 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 sm:rounded-none sm:rounded-l-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Search for posts" type="search" id="search" name="search"
                                    value="{{ request('search') }}">

                            </div>


                            <div>
                                <button type="submit"
                                    class="py-3 px-5 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-primary-700 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Search</button>
                            </div>
                        </div>
                        <div class="mt-6 w-full abosulute top-200 left-300">
                            {{ $posts->links() }}
                        </div>

                    </form>
                </div>
                <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 mb-8">
                    @forelse ($posts as $post)
                        <article
                            class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                            <div class="flex justify-between items-center mb-5 text-gray-500">
                                @php
                                    $colors = [
                                        'red' => 'bg-red-400',
                                        'blue' => 'bg-blue-400',
                                        'green' => 'bg-green-400',
                                        'orange' => 'bg-orange-400',
                                        'purple' => 'bg-purple-400',
                                    ];
                                @endphp
                                <a href="/posts?category={{ $post->category->slug }}"
                                    class="hover:underline text-white">
                                    <span
                                        class="{{ $colors[$post->category->color] ?? 'bg-gray-400' }} text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800 hover:underline">
                                        {{ $post->category->name }}
                                    </span>
                                </a>
                                <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <a href="/posts/{{ $post->slug }}">
                                <h2
                                    class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white hover:underline">
                                    {{ $post->title }}
                                </h2>
                            </a>
                            <p class="mb-5 font-light text-gray-500 dark:text-gray-400">
                                {{ Str::limit($post->body, 120) }}
                            </p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center space-x-4">
                                    <img class="w-7 h-7 rounded-full"
                                        src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/jese-leos.png"
                                        alt="{{ $post->author->name }}" />
                                    <a href="/posts?author={{ $post->author->username }}" class="hover:underline">
                                        <span class="font-medium text-xs dark:text-white">
                                            {{ $post->author->name }}
                                        </span>
                                    </a>
                                </div>
                                <a href="/posts/{{ $post->slug }}" class="text-sm text-blue-500 hover:underline">Read
                                    More &raquo;</a>
                            </div>
                        </article>
                    @empty
                        <p class="font-semibold text-xl">atikel not found</p>
                        <a href="/posts" class="text-blue">&laquo; back to all posts</a>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-layout>

{{-- <article class="py-8 max-w-screen-md border-b border-gray-300">
        <a href="/posts/{{ $post['slug'] }}" class="hover:underline">
            <h2 class="mb-1 text-3xl tracking-tight font--bold text-gray-900">{{ $post['title'] }} </h2>
        </a>
          <div class="text-base text-gray-600">
              <a href="/authors/{{ $post->author->username }}" class="hover:underline">{{ $post->author->name }}</a>

              | in <a href="/categories/{{ $post->category->slug }}" class="hover:underline">{{ $post->category->name }}</a>
               {{ $post->created_at->diffForHumans() }}
          </div>
          <p class="my-4 font-light"> {{ Str::limit( $post['body'],80 )}}</p>
          <a href="/posts/{{ $post['slug'] }}" class="font-medium text-blue-500 hover:underline">Read More &raquo;</a>
     
      </article> --}}
