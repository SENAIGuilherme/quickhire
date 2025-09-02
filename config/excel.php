<?php

return [
    'providers' => [
        // ...existing providers...
        Maatwebsite\Excel\ExcelServiceProvider::class,
    ],
    'aliases' => [
        // ...existing aliases...
        'Excel' => Maatwebsite\Excel\Facades\Excel::class,
    ],
];
