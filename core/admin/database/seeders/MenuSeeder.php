<?php

namespace Database\Seeders;

use App\Enums\MenuLocationEnum;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Main menu',
                'slug' => 'header-menu',
                'location' => MenuLocationEnum::HEADER,
                'pages' => ['quizzes','contests','about-us', 'contact-us', ], // page slugs for main menu
            ],
            [
                'name' => 'Quick Links',
                'slug' => 'quick-links',
                'location' => MenuLocationEnum::QUICK_LINKS,
                'pages' => ['home', 'about-us', 'contact-us', 'login', 'register', 'privacy-policy', 'terms-and-conditions'], // page slugs for footer menu
            ],
            [
                'name' => 'Resources Menu',
                'slug' => 'resources-menu',
                'location' => MenuLocationEnum::RESOURCES_MENU,
                'pages' => ['confidentiality-and-privacy', 'return-and-refund-policy', 'legal-information'], // page slugs for footer bottom menu
            ],
        ];
        $pages = \App\Models\Page::get();

        foreach ($menus as $menuItem) {
            $menu = Menu::create([
                'name' => $menuItem['name'],
                'slug' => $menuItem['slug'],
                'location' => $menuItem['location'],
            ]);
            foreach ($pages as $key => $page) {
                if (! in_array($page->slug, $menuItem['pages'])) {
                    continue;
                }
                MenuItem::create([
                    'title' => $page->title,
                    'menu_id' => $menu->id,
                    'page_id' => $page->id,
                    'parent_id' => null,
                    'order' => $key,
                    'is_primary' => 0,
                    'target' => '_self',
                    'url' => null,
                ]);
            }
        }

    }
}
