<x-layouts.app :title="$page->title">
    <article>
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $page->title }}</h1>
        <div class="mt-6 leading-relaxed text-gray-600">
            {!! nl2br(e($page->content)) !!}
        </div>
    </article>
</x-layouts.app>
