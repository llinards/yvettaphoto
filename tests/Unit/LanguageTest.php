<?php

use App\Support\Language;

it('tells Latvian texts from English ones', function (?string $text, string $language) {
    expect(Language::of($text))->toBe($language);
})->with([
    'Latvian sentence' => ['<p>Tas ir vizuālais stāsts par redzamo un nojaušamo, ko brīžiem grūti nosaukt vārdos.</p>', 'lv'],
    'Latvian title with an English word' => ['Solo izstāde "Kad ierastais mainās" Ieriķu stacijā', 'lv'],
    'English sentence' => ['The show will be held from February 8 to March 4 in Budapest.', 'en'],
    'English sentence with a Latvian name' => ['Iveta Lazdiņa is a Latvian fine art photographer who lives in Sigulda and works in Rīga.', 'en'],
    'nothing' => [null, 'en'],
]);
