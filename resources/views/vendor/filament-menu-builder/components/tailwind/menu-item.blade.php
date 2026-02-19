<li class="group relative {{ $item->wrapper_class }}">
    <a
        href="{{ $item->link }}"
        target="{{ $item->target }}"
        class="text-sm font-medium text-gray-600 transition hover:text-gray-900 {{ $item->link_class }}"
    >
        {{ $item->name }}
    </a>
    @if(! $item->children->isEmpty())
        <ul class="invisible absolute right-0 top-full mt-2 w-48 rounded-lg border border-gray-200 bg-white py-1 opacity-0 shadow-lg transition group-hover:visible group-hover:opacity-100">
            @foreach($item->children as $child)
                <li class="{{ $child->wrapper_class }}">
                    <a
                        href="{{ $child->link }}"
                        target="{{ $child->target }}"
                        class="block px-4 py-2 text-sm text-gray-600 transition hover:bg-gray-50 hover:text-gray-900 {{ $child->link_class }}"
                    >
                        {{ $child->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</li>
