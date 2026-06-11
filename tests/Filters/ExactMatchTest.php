<?php

use Dipeshpokhrel\ModelFilter\Filters\ExactMatch;
use Illuminate\Database\Eloquent\Builder;

test('exact match filter has correct parameter', function (): void {
    $filter = ExactMatch::make('publisher_id');

    $this->assertEquals('publisher_id', $filter->getParameter());
});

test('exact match filter invokes where clause', function (): void {
    $filter = ExactMatch::make('status_id');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('where')->once()->with('status_id', 1);

    $filter($mockQuery, 1);
});
