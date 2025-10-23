<?php

declare(strict_types=1);

use function Pest\Laravel\get;

test('returns a data array from /api/company endpoint', function (): void {
    $response = get('/api/company');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [],
        ]);
});
