<?php

use App\Models\Cv;

use function Pest\Laravel\get;
use function Pest\Laravel\patch;

it('shows the CV with its formatting', function () {
    Cv::create(['content' => '<p><strong>2026</strong> Imagined</p>']);

    get('/cv')->assertSuccessful()->assertSee('<p><strong>2026</strong> Imagined</p>', false);
});

it('updates the CV', function () {
    signIn();
    $cv = Cv::create(['content' => 'Old CV']);

    get('/admin/cv/edit')->assertSuccessful()->assertSee('Old CV');
    $response = patch('/admin/cv', ['id' => $cv->id, 'description-textarea' => 'New CV']);

    $response->assertRedirect('/admin')->assertSessionHas('success', 'CV atjaunots!');
    expect($cv->refresh()->content)->toBe('New CV');
});

it('requires CV content', function () {
    signIn();
    $cv = Cv::create(['content' => 'Old CV']);

    $response = patch('/admin/cv', ['id' => $cv->id, 'description-textarea' => '']);

    $response->assertSessionHasErrors(['description-textarea' => 'Trūkst CV saturs!']);
    expect($cv->refresh()->content)->toBe('Old CV');
});
