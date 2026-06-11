<?php

use Dipeshpokhrel\ModelFilter\Filters\RelationshipExists;
use Illuminate\Database\Eloquent\Builder;

test('relationship exists filter has correct parameter', function (): void {
    $filter = RelationshipExists::make('genre_id');

    $this->assertEquals('genre_id', $filter->getParameter());
});

test('relationship exists relation can be set', function (): void {
    $filter = RelationshipExists::make('genre_id')->relation('genres');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('whereHas')->once()->with('genres', Mockery::type('Closure'));

    $filter->handle($mockQuery, 1);
});
