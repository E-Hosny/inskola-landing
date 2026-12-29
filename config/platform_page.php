<?php

/**
 * About-the-platform page at /platform. Kept separate from config/seo_pages.php,
 * whose entries are the /tutoring/{slug} pages, so /tutoring/platform stays a 404.
 */
return [
    'type' => 'hub',
    'subject' => null,
    'stages' => ['elementary', 'intermediate', 'secondary'],
    'related' => [],
    'canonical_route' => 'platform',
    'form_page' => '/platform',
    'show_subject_select' => true,
    'ar' => [
        'nav_label' => 'منصة إنسكولا',
        'title' => 'منصة تعليمية أونلاين لطلاب السعودية | حصص خصوصية مباشرة | إنسكولا',
        'meta_description' => 'إنسكولا منصة تعليمية أونلاين لطلاب المنهج السعودي: حصص خصوصية مباشرة لكل المواد للابتدائي والمتوسط والثانوي، {price} ريال للحصة، وحصة تجريبية مجانية.',
        'keywords' => 'منصة تعليمية اونلاين, منصة تعليمية سعودية, منصة دروس خصوصية اونلاين, مدرس خصوصي اونلاين, حصص خصوصية اونلاين السعودية',
        'h1' => 'إنسكولا — منصة تعليمية أونلاين للمنهج السعودي',
        'intro' => 'إنسكولا منصة تعليمية سعودية المنهج تقدّم حصصًا خصوصية مباشرة أونلاين لطلاب المرحلة الابتدائية والمتوسطة والثانوية، في كل المواد وفق منهج وزارة التعليم. الحصة فردية مع معلم واحد، بسعر {price} ريال للحصة، ونبدأ معك بحصة تجريبية مجانية.',
        'body' => [
            [
                'heading' => 'ما هي إنسكولا؟',
                'text' => 'إنسكولا ليست منصة كورسات مسجّلة؛ كل حصة مباشرة بين الطالب والمعلم عبر الإنترنت، يشرح فيها المعلم الدرس الذي يحتاجه الطالب ويحل معه التمارين ويجيب عن أسئلته. يناسب ذلك الطالب الذي يحتاج شرحًا أوضح، أو متابعة أولًا بأول، أو مراجعة قبل الاختبارات.',
            ],
            [
                'heading' => 'المراحل الدراسية',
                'text' => 'نغطي المرحلة الابتدائية من الأول إلى السادس، والمرحلة المتوسطة من الأول إلى الثالث، والمرحلة الثانوية بكل صفوفها.',
                'links' => [
                    ['slug' => 'elementary', 'label' => 'المرحلة الابتدائية'],
                    ['slug' => 'intermediate', 'label' => 'المرحلة المتوسطة'],
                    ['slug' => 'secondary', 'label' => 'المرحلة الثانوية'],
                ],
            ],
            [
                'heading' => 'المواد المتاحة',
                'text' => 'الرياضيات، والعلوم، واللغة العربية (لغتي)، واللغة الإنجليزية، والقرآن الكريم، وغيرها من مواد المنهج السعودي؛ ولطلاب الثانوي: الفيزياء والكيمياء والأحياء وباقي المواد.',
                'links' => [
                    ['slug' => 'math', 'label' => 'الرياضيات'],
                    ['slug' => 'science', 'label' => 'العلوم'],
                    ['slug' => 'arabic', 'label' => 'اللغة العربية (لغتي)'],
                    ['slug' => 'english', 'label' => 'اللغة الإنجليزية'],
                    ['slug' => 'quran', 'label' => 'القرآن الكريم'],
                    ['slug' => 'math-elementary', 'label' => 'رياضيات ابتدائي'],
                ],
            ],
            [
                'heading' => 'السعر والحصة التجريبية',
                'text' => 'سعر الحصة {price} ريال لكل المراحل والمواد، بدون اشتراك إلزامي. ونبدأ بحصة تجريبية مجانية حتى تتأكد أن المعلم وطريقة الشرح مناسبان لابنك أو ابنتك.',
            ],
            [
                'heading' => 'كيف تبدأ؟ ثلاث خطوات',
                'text' => '',
                'steps' => [
                    'أرسل الصف والمادة عبر النموذج أو واتساب.',
                    'نرشّح لك المعلم المناسب ونتفق على الموعد.',
                    'تحضر الحصة التجريبية المجانية أونلاين، ثم تكمل بالحصص التي تحتاجها.',
                ],
            ],
        ],
        'bullets' => [
            'حصص خصوصية مباشرة وفردية أونلاين',
            'كل مواد المنهج السعودي للابتدائي والمتوسط والثانوي',
            '{price} ريال للحصة لكل المراحل',
            'حصة تجريبية مجانية',
            'مواعيد مرنة يُتفق عليها معك',
        ],
        'cta' => 'احجز الحصة التجريبية المجانية',
        'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة تجريبية في منصة إنسكولا (الحصة {price} ريال)',
        'pricing_note' => 'حصة مباشرة عبر الإنترنت مع معلم متخصص',
        'faq' => [
            'heading' => 'أسئلة شائعة عن منصة إنسكولا',
            'items' => [
                [
                    'question' => 'هل إنسكولا منصة للمنهج السعودي؟',
                    'answer' => 'نعم، كل الحصص وفق منهج وزارة التعليم في المملكة العربية السعودية، للمرحلة الابتدائية والمتوسطة والثانوية.',
                ],
                [
                    'question' => 'هل الحصص مباشرة أم مسجّلة؟',
                    'answer' => 'الحصص مباشرة أونلاين وفردية بين الطالب والمعلم، وليست فيديوهات مسجّلة.',
                ],
                [
                    'question' => 'كم سعر الحصة؟',
                    'answer' => '{price} ريال للحصة الواحدة، لكل المراحل والمواد.',
                ],
                [
                    'question' => 'هل توجد حصة تجريبية؟',
                    'answer' => 'نعم، الحصة الأولى تجريبية ومجانية.',
                ],
                [
                    'question' => 'كيف يتم اختيار المعلم؟',
                    'answer' => 'بعد أن ترسل الصف والمادة نرشّح لك معلمًا متخصصًا في المادة والمرحلة، ويمكنك طلب تغييره إذا لم يكن مناسبًا.',
                ],
                [
                    'question' => 'ما المواد المتاحة لطلاب الثانوي؟',
                    'answer' => 'كل مواد الثانوي في المنهج السعودي، مثل الرياضيات والفيزياء والكيمياء والأحياء واللغة الإنجليزية.',
                ],
            ],
        ],
    ],
    'en' => [
        'nav_label' => 'Inskola Platform',
        'title' => 'Online Education Platform for Saudi Students | Live Private Lessons | Inskola',
        'meta_description' => 'Inskola is an online education platform for students following the Saudi curriculum: live private lessons in all subjects for elementary, intermediate and secondary stages, {price} SAR per lesson, and a free trial lesson.',
        'keywords' => 'online education platform, Saudi education platform, online private tutoring platform, online private tutor, online private lessons Saudi Arabia',
        'h1' => 'Inskola — An Online Education Platform for the Saudi Curriculum',
        'intro' => 'Inskola is an online education platform for the Saudi curriculum. It offers live private online lessons for elementary, intermediate and secondary students in all subjects, aligned with the Ministry of Education curriculum. Each lesson is one-to-one with a single teacher, at {price} SAR per lesson, and we start with a free trial lesson.',
        'body' => [
            [
                'heading' => 'What is Inskola?',
                'text' => 'Inskola is not a platform of recorded courses. Every lesson is live between the student and the teacher over the internet: the teacher explains the lesson the student needs, solves exercises with them and answers their questions. This suits students who need a clearer explanation, continuous follow-up, or a review before exams.',
            ],
            [
                'heading' => 'School stages',
                'text' => 'We cover elementary school from first to sixth grade, intermediate school from first to third grade, and all secondary grades.',
                'links' => [
                    ['slug' => 'elementary', 'label' => 'Elementary stage'],
                    ['slug' => 'intermediate', 'label' => 'Intermediate stage'],
                    ['slug' => 'secondary', 'label' => 'Secondary stage'],
                ],
            ],
            [
                'heading' => 'Available subjects',
                'text' => 'Mathematics, science, Arabic (Lughati), English, the Quran, and other subjects of the Saudi curriculum; and for secondary students: physics, chemistry, biology and the rest of the subjects.',
                'links' => [
                    ['slug' => 'math', 'label' => 'Mathematics'],
                    ['slug' => 'science', 'label' => 'Science'],
                    ['slug' => 'arabic', 'label' => 'Arabic (Lughati)'],
                    ['slug' => 'english', 'label' => 'English'],
                    ['slug' => 'quran', 'label' => 'Quran'],
                    ['slug' => 'math-elementary', 'label' => 'Elementary Math'],
                ],
            ],
            [
                'heading' => 'Price and free trial',
                'text' => 'The price is {price} SAR per lesson for all stages and subjects, with no required subscription. We start with a free trial lesson so you can make sure the teacher and the teaching method suit your son or daughter.',
            ],
            [
                'heading' => 'How to start? Three steps',
                'text' => '',
                'steps' => [
                    'Send the grade and subject through the form or WhatsApp.',
                    'We recommend a suitable teacher and agree on the time.',
                    'Attend the free trial lesson online, then continue with the lessons you need.',
                ],
            ],
        ],
        'bullets' => [
            'Live one-to-one private lessons online',
            'All Saudi curriculum subjects for elementary, intermediate and secondary stages',
            '{price} SAR per lesson for all stages',
            'Free trial lesson',
            'Flexible times agreed with you',
        ],
        'cta' => 'Book your free trial lesson',
        'whatsapp_text' => 'Hello, I would like to book a trial lesson on the Inskola platform ({price} SAR per lesson)',
        'pricing_note' => 'A live online lesson with a specialized teacher',
        'faq' => [
            'heading' => 'Frequently asked questions about the Inskola platform',
            'items' => [
                [
                    'question' => 'Is Inskola a platform for the Saudi curriculum?',
                    'answer' => 'Yes, all lessons follow the Ministry of Education curriculum in the Kingdom of Saudi Arabia, for the elementary, intermediate and secondary stages.',
                ],
                [
                    'question' => 'Are the lessons live or recorded?',
                    'answer' => 'The lessons are live and one-to-one online between the student and the teacher, not recorded videos.',
                ],
                [
                    'question' => 'How much does a lesson cost?',
                    'answer' => '{price} SAR per lesson, for all stages and subjects.',
                ],
                [
                    'question' => 'Is there a trial lesson?',
                    'answer' => 'Yes, the first lesson is a free trial.',
                ],
                [
                    'question' => 'How is the teacher chosen?',
                    'answer' => 'After you send the grade and subject, we recommend a teacher who specializes in the subject and stage, and you can ask to change the teacher if they are not suitable.',
                ],
                [
                    'question' => 'What subjects are available for secondary students?',
                    'answer' => 'All secondary subjects in the Saudi curriculum, such as mathematics, physics, chemistry, biology and English.',
                ],
            ],
        ],
    ],
];
