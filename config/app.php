<?php

/**
 * Core application configuration.
 *
 * `base_url` should stay '' if the site is deployed at the root of its
 * domain (document root = /public). If it instead lives in a sub-folder
 * (e.g. https://example.com/labels), set it to '/labels'.
 */
return [
    'app_name'   => 'نظام قسم هندسة الحفر وإنتاج النفط والغاز',
    'base_url'   => '',
    'base_path'  => dirname(__DIR__),
    'db_path'    => dirname(__DIR__) . '/storage/database.sqlite',
    'upload_path' => dirname(__DIR__) . '/storage/uploads',
    'max_upload_bytes' => 5 * 1024 * 1024, // 5 MB

    'label' => [
        'width_in'  => 3.25,
        'height_in' => 1.0,
        'columns'   => 2,
    ],
];
