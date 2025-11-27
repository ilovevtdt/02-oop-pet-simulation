<?php

require_once __DIR__ . '/../student/Pet.php';

test('Pet class exists', function () {
    expect(class_exists('Pet'))->toBeTrue();
});

test('Constructor sets name, hunger = 50, happiness = 50', function () {
    $pet = new Pet("Bobby");

    expect($pet->name)->toBe("Bobby");

    ob_start();
    $pet->printInfo();
    $output = ob_get_clean();

    expect($output)->toContain('hunger = 50');
    expect($output)->toContain('happiness = 50');
});

test('feed() decreases hunger by 10 and increases happiness by 5', function () {
    $pet = new Pet("Bobby");

    $pet->feed();

    ob_start();
    $pet->printInfo();
    $output = ob_get_clean();

    expect($output)->toContain('hunger = 40');
    expect($output)->toContain('happiness = 55');
});

test('play() increases hunger by 15 and increases happiness by 10', function () {
    $pet = new Pet("Bobby");

    $pet->play();

    ob_start();
    $pet->printInfo();
    $output = ob_get_clean();

    expect($output)->toContain('hunger = 65');
    expect($output)->toContain('happiness = 60');
});

test('tick() increases hunger by 5 and decreases happiness by 5', function () {
    $pet = new Pet("Bobby");

    $pet->tick();

    ob_start();
    $pet->printInfo();
    $output = ob_get_clean();

    expect($output)->toContain('hunger = 55');
    expect($output)->toContain('happiness = 45');
});

test('Too much feeding throws exception', function () {
    $pet = new Pet("Bobby");

    // Feed 6 times → hunger drops from 50 → 40 → 30 → 20 → 10 → 0 → -10 (dies)
    for ($i = 0; $i < 6; $i++) {
        $pet->feed();
    }
})->throws(Exception::class, 'Bobby died from eating too much');

test('Too much playing causes starvation exception', function () {
    $pet = new Pet("Bobby");

    // Play 4 times → hunger = 50 → 65 → 80 → 95 → 110 (dies)
    for ($i = 0; $i < 4; $i++) {
        $pet->play();
    }
})->throws(Exception::class, 'Bobby died of starvation');

test('Too many ticks cause depression exception', function () {
    $pet = new Pet("Bobby");

    // Every tick: happiness -= 5 → 50 → 45 → 40 → ... eventually < 0
    $pet->feed();
    for ($i = 0; $i < 12; $i++) {
        $pet->tick();
    }
})->throws(Exception::class, 'Bobby died of depression');

test('printInfo() prints correct format', function () {
    $pet = new Pet("Bobby");

    ob_start();
    $pet->printInfo();
    $output = ob_get_clean();

    expect($output)->toBe("Bobby: hunger = 50, happiness = 50");
});
