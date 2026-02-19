<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use Biostate\FilamentMenuBuilder\Models\Menu;
use Biostate\FilamentMenuBuilder\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);
        $pages = Page::factory()->createMany([
            ['title' => __('Getting started'), 'slug' => 'getting-started', 'content' => __('Welcome to the getting started guide. This page will help you understand the basics of the Filament elegant menu builder plugin.')],
            ['title' => __('Documentation'), 'slug' => 'documentation', 'content' => __('Comprehensive documentation for using the elegant menu builder plugin in your Filament admin panel.')],
            ['title' => __('Features'), 'slug' => 'features', 'content' => __('Explore all the features including drag-and-drop ordering, nested menus, model linking, and route-based menu items.')],
            ['title' => __('Frequently asked questions'), 'slug' => 'faq', 'content' => __('Frequently asked questions about the Filament elegant menu builder plugin.')],
            ['title' => __('Changelog'), 'slug' => 'changelog', 'content' => __('View the latest changes and updates to the plugin.')],
        ]);

        $categories = Category::factory()->createMany([
            ['name' => __('Tutorials'), 'slug' => 'tutorials'],
            ['name' => __('Guides'), 'slug' => 'guides'],
            ['name' => __('News'), 'slug' => 'news'],
            ['name' => __('Resources'), 'slug' => 'resources'],
            ['name' => __('Community'), 'slug' => 'community'],
        ]);

        $mainMenu = Menu::create(['name' => __('Main menu'), 'slug' => 'main-menu']);

        $homeItem = MenuItem::create([
            'name' => __('Home'),
            'type' => 'route',
            'route' => 'home',
            'route_parameters' => [],
            'target' => '_self',
            'menu_id' => $mainMenu->id,
            '_lft' => 1,
            '_rgt' => 2,
        ]);

        $pagesParent = MenuItem::create([
            'name' => __('Pages'),
            'type' => 'link',
            'url' => '#',
            'target' => '_self',
            'menu_id' => $mainMenu->id,
            '_lft' => 3,
            '_rgt' => 8,
        ]);

        MenuItem::create([
            'name' => __('Getting started'),
            'type' => 'model',
            'menuable_type' => Page::class,
            'menuable_id' => $pages[0]->id,
            'target' => '_self',
            'menu_id' => $mainMenu->id,
            'parent_id' => $pagesParent->id,
            '_lft' => 4,
            '_rgt' => 5,
        ]);

        MenuItem::create([
            'name' => __('Documentation'),
            'type' => 'model',
            'menuable_type' => Page::class,
            'menuable_id' => $pages[1]->id,
            'target' => '_self',
            'menu_id' => $mainMenu->id,
            'parent_id' => $pagesParent->id,
            '_lft' => 6,
            '_rgt' => 7,
        ]);

        MenuItem::create([
            'name' => __('About'),
            'type' => 'route',
            'route' => 'about',
            'route_parameters' => [],
            'target' => '_self',
            'menu_id' => $mainMenu->id,
            '_lft' => 9,
            '_rgt' => 10,
        ]);

        MenuItem::create([
            'name' => __('Contact'),
            'type' => 'route',
            'route' => 'contact',
            'route_parameters' => [],
            'target' => '_self',
            'menu_id' => $mainMenu->id,
            '_lft' => 11,
            '_rgt' => 12,
        ]);

        $footerMenu = Menu::create(['name' => __('Footer menu'), 'slug' => 'footer-menu']);

        MenuItem::create([
            'name' => __('Home'),
            'type' => 'route',
            'route' => 'home',
            'route_parameters' => [],
            'target' => '_self',
            'menu_id' => $footerMenu->id,
            '_lft' => 1,
            '_rgt' => 2,
        ]);

        MenuItem::create([
            'name' => __('About'),
            'type' => 'route',
            'route' => 'about',
            'route_parameters' => [],
            'target' => '_self',
            'menu_id' => $footerMenu->id,
            '_lft' => 3,
            '_rgt' => 4,
        ]);

        MenuItem::create([
            'name' => __('Contact'),
            'type' => 'route',
            'route' => 'contact',
            'route_parameters' => [],
            'target' => '_self',
            'menu_id' => $footerMenu->id,
            '_lft' => 5,
            '_rgt' => 6,
        ]);

        MenuItem::create([
            'name' => __('Tutorials'),
            'type' => 'model',
            'menuable_type' => Category::class,
            'menuable_id' => $categories[0]->id,
            'target' => '_self',
            'menu_id' => $footerMenu->id,
            '_lft' => 7,
            '_rgt' => 8,
        ]);

        MenuItem::create([
            'name' => __('Resources'),
            'type' => 'model',
            'menuable_type' => Category::class,
            'menuable_id' => $categories[3]->id,
            'target' => '_self',
            'menu_id' => $footerMenu->id,
            '_lft' => 9,
            '_rgt' => 10,
        ]);
    }
}
