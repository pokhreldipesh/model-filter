<?php

use Dipeshpokhrel\ModelFilter\Filters\NullCheck;
use Illuminate\Database\Eloquent\Builder;

test('null check filter has correct parameter', function (): void {
    $filter = NullCheck::make('deleted_at');

    $this->assertEquals('deleted_at', $filter->getParameter());
});

test('null check filter invokes whereNull', function (): void {
    $filter = NullCheck::make('deleted_at');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('whereNull')->once()->with('deleted_at');

    $filter($mockQuery, null);
});

test('null check column can be overridden', function (): void {
    $filter = NullCheck::make('parent')->column('parent_id');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('whereNull')->once()->with('parent_id');

    $filter($mockQuery, null);
});

test('null check mapping works', function (): void {
    $filter = NullCheck::make('parent')
        ->column('parent_id')
        ->mapping([
            'top' => 'null',
            'sub' => 'not_null',
        ]);

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('whereNull')->once()->with('parent_id');

    $filter($mockQuery, 'top');
});
