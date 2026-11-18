<?php

use App\Models\Page;

test('returns a successful response', function () {
    Page::factory()->home()->create();

    $response = $this->get(route('home'));

    $response->assertOk();
});
