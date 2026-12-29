<?php

/**
 * Registry of services shown on the dashboard.
 *
 * To add a new service later: create its folder under public/services/<key>/,
 * give it its own routes, and add an entry here. Nothing else in the app
 * needs to change — the dashboard and sidebar read this list automatically.
 *
 * status: 'available' shows a working link; 'soon' shows a placeholder tag.
 */
return [
    [
        'key'         => 'labels',
        'title'       => 'بطاقات أسماء الطلبة',
        'description' => 'استيراد كشف بأسماء الطلبة من ملف إكسل، وطباعة بطاقات تعريفية جاهزة لوضعها على الطاولات أو الكراسي.',
        'url'         => '/services/labels/index.php',
        'status'      => 'available',
    ],
    [
        'key'         => 'attendance',
        'title'       => 'سجل الحضور',
        'description' => 'تتبع حضور الطلبة لكل محاضرة وإصدار تقارير دورية. (مثال لخدمة قادمة — عدّل أو احذف هذا السطر)',
        'url'         => null,
        'status'      => 'soon',
    ],
    [
        'key'         => 'grades',
        'title'       => 'إدارة الدرجات',
        'description' => 'رصد درجات الطلبة وإصدار كشوف النتائج النهائية. (مثال لخدمة قادمة — عدّل أو احذف هذا السطر)',
        'url'         => null,
        'status'      => 'soon',
    ],
];
