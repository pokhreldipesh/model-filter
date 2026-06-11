<?php

use Dipeshpokhrel\ModelFilter\Filters\Custom;
use Illuminate\Database\Eloquent\Builder;

test('custom filter has correct parameter', function (): void {
    $filter = Custom::make('parent', fn ($q, $v) => null);

    $this->assertEquals('parent', $filter->getParameter());
});

test('custom filter uses constructor callback', function (): void {
    $invoked = false;

    $filter = Custom::make('type', function () use (&$invoked): void {
        $invoked = true;
    });

    $mockQuery = Mockery::mock(Builder::class);

    $filter($mockQuery, 'value');

    $this->assertTrue($invoked);
});

test('custom filter using method overrides handler', function (): void {
    $invoked = false;

    $filter = Custom::make('type')
        ->using(function () use (&$invoked): void {
            $invoked = true;
        });

    $mockQuery = Mockery::mock(Builder::class);

    $filter($mockQuery, 'value');

    $this->assertTrue($invoked);
});
