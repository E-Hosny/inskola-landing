<?php

/**
 * Options for the shared contact / booking form.
 * Elementary (1-6), intermediate (1-3) and secondary (1-3).
 * Keys are the stable values stored in the contacts table.
 */
return [

    'grades' => [
        'elementary-1' => ['ar' => 'الأول الابتدائي', 'en' => 'Elementary - Grade 1'],
        'elementary-2' => ['ar' => 'الثاني الابتدائي', 'en' => 'Elementary - Grade 2'],
        'elementary-3' => ['ar' => 'الثالث الابتدائي', 'en' => 'Elementary - Grade 3'],
        'elementary-4' => ['ar' => 'الرابع الابتدائي', 'en' => 'Elementary - Grade 4'],
        'elementary-5' => ['ar' => 'الخامس الابتدائي', 'en' => 'Elementary - Grade 5'],
        'elementary-6' => ['ar' => 'السادس الابتدائي', 'en' => 'Elementary - Grade 6'],
        'intermediate-1' => ['ar' => 'الأول المتوسط', 'en' => 'Intermediate - Grade 1'],
        'intermediate-2' => ['ar' => 'الثاني المتوسط', 'en' => 'Intermediate - Grade 2'],
        'intermediate-3' => ['ar' => 'الثالث المتوسط', 'en' => 'Intermediate - Grade 3'],
        'secondary-1' => ['ar' => 'الصف الأول الثانوي', 'en' => 'Secondary - Grade 1'],
        'secondary-2' => ['ar' => 'الصف الثاني الثانوي', 'en' => 'Secondary - Grade 2'],
        'secondary-3' => ['ar' => 'الصف الثالث الثانوي', 'en' => 'Secondary - Grade 3'],
    ],

    'subjects' => [
        'math' => ['ar' => 'الرياضيات', 'en' => 'Mathematics'],
        'arabic' => ['ar' => 'لغتي', 'en' => 'Arabic (Lughati)'],
        'english' => ['ar' => 'اللغة الإنجليزية', 'en' => 'English'],
        'science' => ['ar' => 'العلوم', 'en' => 'Science'],
        'social_studies' => ['ar' => 'الدراسات الاجتماعية', 'en' => 'Social Studies'],
        'quran' => ['ar' => 'القرآن الكريم', 'en' => 'Quran'],
        'scratch' => ['ar' => 'سكراتش / البرمجة', 'en' => 'Scratch / Programming'],
    ],

    // Throttle for POST /contact (requests per minute, per IP). Mobile carriers in KSA
    // share IPs between many phones (CGNAT), so keep this above a handful.
    'rate_limit_per_minute' => 10,

    // New-lead alert. A mail failure must never lose the saved contact.
    'notify_email' => env('CONTACT_NOTIFY_EMAIL', 'inskola.academy@gmail.com'),

];
