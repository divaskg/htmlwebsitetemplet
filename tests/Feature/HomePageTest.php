<?php

declare(strict_types=1);

use App\Models\Setting;
use Database\Seeders\BranchSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed([CategorySeeder::class, BranchSeeder::class]);
});

it('renders the home page with the eight categories in the mega menu', function (): void {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Plate Bevelling Machines')
        ->assertSee('Hydraulic Punchers and Presses')
        ->assertSee('Skip to main content');
    expect(substr_count($response->getContent(), 'class="mega__link"'))->toBe(8);
});

it('hides the quick contact buttons until numbers are set', function (): void {
    $this->get('/')->assertDontSee('quick-contact');

    Setting::put('contact.whatsapp', '+91 98765 43210');
    Setting::put('contact.phone', '+91 11 2345 6789');

    $this->get('/')
        ->assertSee('https://wa.me/919876543210', false)
        ->assertSee('tel:+911123456789', false);
});

it('shows the head office address in the footer', function (): void {
    $this->get('/')->assertSee('HSIIDC Kundli');
});
