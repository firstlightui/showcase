<?php

use Native\Mobile\Testing\Native;

/** @return array<string, mixed>|null */
function chipBarNode(array $tree): ?array
{
    if (($tree['type'] ?? null) === 'firstlight.chip-bar') {
        return $tree;
    }

    foreach ($tree['children'] ?? [] as $child) {
        if ($found = chipBarNode($child)) {
            return $found;
        }
    }

    return null;
}

it('publishes a bill chip bar that peeks again with a new token', function () {
    $screen = Native::visit('/components/chip-bar');
    $bar = chipBarNode($screen->tree());

    expect($screen->tree()['props']['nav_title'] ?? null)->toBe('Firstlight Chip Bar')
        ->and($bar['props'])->toBe(['a11y_label' => 'Bill details', 'peek' => 'bill-1'])
        ->and(array_column($bar['children'], 'type'))->toBe(['firstlight.date-picker', 'firstlight.select', 'firstlight.select', 'firstlight.select'])
        ->and(array_column(array_column($bar['children'], 'props'), 'variant'))->each->toBe('chip');

    $screen->tap('Peek again');

    expect(chipBarNode($screen->tree())['props']['peek'])->toBe('bill-2');

    $screen->assertAccessible();
});

it('publishes the stable Chip Bar documentation capture without a peek', function () {
    $screen = Native::visit('/captures/chip-bar');
    $bar = chipBarNode($screen->tree());

    expect($screen->tree()['props']['title'] ?? null)->toBe('Firstlight Chip Bar')
        ->and($bar['props'])->toBe(['a11y_label' => 'Bill details'])
        ->and(count($bar['children']))->toBe(4);

    $screen->assertAccessible();
});
