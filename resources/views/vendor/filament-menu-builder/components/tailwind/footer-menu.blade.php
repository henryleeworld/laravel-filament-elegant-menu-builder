<ul class="flex flex-wrap items-center justify-center gap-6">
    @foreach($menuItems as $menuItem)
        <li class="{{ $menuItem->wrapper_class }}">
            <a
                href="{{ $menuItem->link }}"
                target="{{ $menuItem->target }}"
                class="text-sm text-gray-500 transition hover:text-gray-900 {{ $menuItem->link_class }}"
            >
                {{ $menuItem->name }}
            </a>
        </li>
    @endforeach
</ul>
