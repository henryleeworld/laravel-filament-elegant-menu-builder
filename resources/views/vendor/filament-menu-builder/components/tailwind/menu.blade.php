<ul class="flex items-center gap-6">
    @foreach($menuItems as $menuItem)
        @include('filament-menu-builder::components.tailwind.menu-item', ['item' => $menuItem])
    @endforeach
</ul>
