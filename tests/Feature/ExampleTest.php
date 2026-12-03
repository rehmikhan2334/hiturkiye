<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_a_language(): void
    {
        $this->get('/')->assertRedirect();
    }

    public function test_every_page_loads_in_every_language(): void
    {
        $pages = ['', '/explore', '/services', '/cities', '/cities/istanbul', '/events', '/events/istanbul-jazz-festival',
            '/offers', '/providers/bosphorus-pearl-hotel', '/about', '/faq', '/contact', '/account/login', '/account/register'];

        foreach (array_keys(config('locales.supported')) as $locale) {
            foreach ($pages as $page) {
                $this->get('/'.$locale.$page)->assertOk();
            }
        }
    }

    public function test_arabic_is_right_to_left(): void
    {
        $this->get('/ar')->assertSee('dir="rtl"', false);
    }
}
