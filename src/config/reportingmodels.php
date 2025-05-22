<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Adatbázis kapcsolat
    |--------------------------------------------------------------------------
    |
    | A kapcsolat nevét itt állíthatod be. Ez a "mysqlreporting", amely
    | a config/database.php fájlban hivatkozik az EXTERNAL_MYSQL_DB_*
    | környezeti változókra.
    |
    */

    'connection' => env('EXTERNAL_MYSQL_DB_CONNECTION', 'mysqlreporting'),

    /*
    |--------------------------------------------------------------------------
    | Tábla neve
    |--------------------------------------------------------------------------
    |
    | A TimeEntry modell által használt adatbázistábla neve.
    |
    */

    'table_name' => 'time_entries',

    /*
    |--------------------------------------------------------------------------
    | Alapértelmezett beállítások
    |--------------------------------------------------------------------------
    */

    'default_operator_id' => null,
    'enable_logging' => false,

];