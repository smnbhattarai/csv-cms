<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\get;

test('returns a data array from /api/company endpoint', function (): void {
    $response = get('/api/company');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [],
        ]);
});

test('rejects invalid file type when uploading to /api/company', function (): void {
    Storage::fake('local');
    $invalidFile = UploadedFile::fake()->create('file.txt', 10, 'text/plain');
    $response = $this->postJson('/api/company', [
        'csvFile' => $invalidFile,
    ]);
    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['csvFile']);
});
