<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <article class="py-8 max-w-screen-md text-white">

        <h2 class="mb-1 text-3xl tracking-tight font-bold text-white">
            {{ $post['title'] }}
        </h2>

        <div class="text-base text-white">
            <a href="#" class="hover:underline text-white">{{ $post['author'] }}</a>
            | 1 January 2024
        </div>

        <p class="my-4 font-light text-justify leading-relaxed text-white">
            {{ $post['body'] }}
        </p>

        <a href="/blog" class="font-medium text-blue-400 hover:underline">
            &laquo; Back to posts
        </a>

    </article>
</x-layout>