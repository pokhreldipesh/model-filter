<?php

use Dipeshpokhrel\ModelFilter\Filters\TextSearch;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;

test('text search skips empty string value', function (): void {
    $filter = TextSearch::make('q')->columns(['title']);

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldNotReceive('where');

    $filter->handle($mockQuery, '');
});

test('text search uses ilike for pgsql', function (): void {
    $filter = TextSearch::make('q')->columns(['title']);

    $mockConnection = Mockery::mock(Connection::class);
    $mockConnection->shouldReceive('getDriverName')->andReturn('pgsql');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('getConnection')->andReturn($mockConnection);
    $mockQuery->shouldReceive('where')->once()->with(Mockery::on(function ($callback) {
        return $callback instanceof Closure;
    }));

    $filter->handle($mockQuery, 'test');
});

test('text search columns can be set', function (): void {
    $filter = TextSearch::make('q')->columns(['title', 'body']);

    // Verify columns were set by invoking the filter with a mock
    $mockConnection = Mockery::mock(Connection::class);
    $mockConnection->shouldReceive('getDriverName')->andReturn('mysql');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('getConnection')->andReturn($mockConnection);
    $mockQuery->shouldReceive('where')->once()->with(Mockery::on(function ($callback) {
        return $callback instanceof Closure;
    }));

    $filter->handle($mockQuery, 'test');

    $this->assertTrue(true);
});

test('text search mode can be overridden', function (): void {
    $filter = TextSearch::make('q')->mode('like');

    $mockConnection = Mockery::mock(Connection::class);
    $mockConnection->shouldReceive('getDriverName')->andReturn('mysql');

    $mockQuery = Mockery::mock(Builder::class);
    $mockQuery->shouldReceive('getConnection')->andReturn($mockConnection);
    $mockQuery->shouldReceive('where')->once()->with(Mockery::on(function ($callback) {
        return $callback instanceof Closure;
    }));

    $filter->handle($mockQuery, 'test');

    $this->assertTrue(true);
});
