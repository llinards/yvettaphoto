<?php

use App\Support\HiddenEmail;

it('hides email addresses and leaves everything else alone', function (string $html, string $hidden) {
    expect(HiddenEmail::in($html))->toBe($hidden);
})->with([
    'link with other words' => ['<a href="mailto:a@example.com">here</a>', '<a data-mailto="YUBleGFtcGxlLmNvbQ==">here</a>'],
    'link that shows the address' => ['<a href="mailto:a@example.com" class="x">a@example.com</a>', '<a data-mailto="YUBleGFtcGxlLmNvbQ==" class="x"><span data-email="YUBleGFtcGxlLmNvbQ==">a [at] example.com</span></a>'],
    'plain address at the end of a sentence' => ['<p>Write to a@example.com.</p>', '<p>Write to <span data-email="YUBleGFtcGxlLmNvbQ==">a [at] example.com</span>.</p>'],
    'gallery name' => ['<p>Shape at PH21@Barcelona. A show</p>', '<p>Shape at PH21@Barcelona. A show</p>'],
    'web address' => ['<a href="https://example.com/@iveta.photo">Profile</a>', '<a href="https://example.com/@iveta.photo">Profile</a>'],
]);
