<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Text Search Mode
    |--------------------------------------------------------------------------
    |
    | The default operator used for text search queries. Supported values:
    | 'ilike' (PostgreSQL), 'like' (MySQL/SQLite), or null for auto-detect.
    |
    */

    'text_search_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Default Sort Column
    |--------------------------------------------------------------------------
    |
    | The default column used for sorting when no sort_by parameter is provided.
    |
    */

    'default_sort' => 'id',

    /*
    |--------------------------------------------------------------------------
    | Default Sort Direction
    |--------------------------------------------------------------------------
    |
    | The default direction used for sorting. Either 'asc' or 'desc'.
    |
    */

    'default_sort_direction' => 'asc',
];
