<?php

it('rejects unauthenticated access to protected student routes', function (): void {
    $response = $this->getJson('/api/students');

    $response->assertUnauthorized()
        ->assertJsonPath('success', false);
});