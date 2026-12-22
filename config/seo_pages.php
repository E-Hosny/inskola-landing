<?php

/**
 * Public SEO landing pages for subjects and stages actually offered.
 * Elementary, intermediate and secondary, including the secondary stage page /tutoring/secondary.
 */
return [

    'math' => [
        'type' => 'subject',
        'subject' => 'math',
        'stages' => ['elementary', 'intermediate', 'secondary'],
        'related' => ['math-elementary', 'math-intermediate', 'science', 'elementary', 'intermediate'],
        'ar' => [
            'nav_label' => 'الرياضيات',
            'title' => 'مدرس رياضيات أونلاين للمنهج السعودي | إنسكولا',
            'meta_description' => 'احجز مدرس رياضيات أونلاين للمراحل الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم السعودية. حصة مباشرة بـ {price} ريال مع شرح وتمارين ومتابعة.',
            'keywords' => 'مدرس رياضيات أونلاين, شرح رياضيات المنهج السعودي, معلم رياضيات خصوصي, حصص رياضيات أونلاين السعودية',
            'h1' => 'مدرس رياضيات أونلاين وفق المنهج السعودي',
            'intro' => 'تساعد إنسكولا طلاب الابتدائي والمتوسط والثانوي على فهم الرياضيات عبر حصص مباشرة أونلاين مع معلمين ومعلمات ملمّين بمنهج وزارة التعليم.',
            'body' => [
                [
                    'heading' => 'لماذا يحتاج الطالب مدرس رياضيات خصوصي؟',
                    'text' => 'الرياضيات مادة تراكمية؛ أي ضعف في الجمع أو الكسور أو المعادلات يظهر لاحقاً في الاختبارات. الحصة الخصوصية تركز على نقاط الضعف وتعيد بناء الفهم خطوة بخطوة.',
                ],
                [
                    'heading' => 'ما الذي تشمله حصة الرياضيات؟',
                    'text' => 'شرح مباشر للمفهوم، أمثلة من أسلوب المنهج السعودي، تمارين أثناء الحصة، وملاحظات بسيطة تساعد ولي الأمر على المتابعة بعد الجلسة.',
                ],
                [
                    'heading' => 'المراحل المتوفرة',
                    'text' => 'نغطي المرحلة الابتدائية والمتوسطة والثانوية. حدّد صف ابنك عند التواصل لنرشّح المعلم المناسب.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة فردية أونلاين',
                'شرح وفق منهج وزارة التعليم',
                'تمارين مركّزة على أخطاء الطالب',
                'سعر واضح: {price} ريال للحصة',
            ],
            'cta' => 'احجز حصة رياضيات الآن',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة رياضيات أونلاين عبر إنسكولا (الحصة {price} ريال)',

            // Extra sections shown on /tutoring/math only (Arabic).
            'stage_breakdown' => [
                'heading' => 'مدرس رياضيات للمرحلة الابتدائية والمتوسطة والثانوية',
                'items' => [
                    [
                        'label' => 'الابتدائي:',
                        'text' => 'تأسيس في العمليات الحسابية والكسور وحل المسائل الكلامية، ومتابعة دروس كتاب الوزارة صف بصف.',
                        'link_slug' => 'math-elementary',
                        'link_label' => 'رياضيات ابتدائي',
                    ],
                    [
                        'label' => 'المتوسط:',
                        'text' => 'المعادلات والأعداد السالبة والنسب، ومراجعة قبل اختبارات المدرسة.',
                        'link_slug' => 'math-intermediate',
                        'link_label' => 'رياضيات متوسط',
                    ],
                    [
                        'label' => 'الثانوي:',
                        'text' => 'كل مواد الثانوي في المنهج السعودي.',
                    ],
                ],
            ],
            'faq' => [
                'heading' => 'أسئلة يسألها أولياء الأمور عن حصص الرياضيات',
                'items' => [
                    [
                        'question' => 'هل الشرح وفق منهج وزارة التعليم؟',
                        'answer' => 'نعم. الحصص موجّهة لطلاب المرحلة الابتدائية والمتوسطة والثانوية وفق منهج وزارة التعليم، حتى يرتبط الشرح بما يدرسه ابنك في المدرسة.',
                    ],
                    [
                        'question' => 'ابني ضعيف في الأساسيات، نبدأ من درس الفصل أم من التأسيس؟',
                        'answer' => 'إذا كان الضعف في مفاهيم سابقة تعيق فهم الدرس الحالي، يحدد المعلم موضع الخلل أولًا ثم يؤسس عليه، مع ربطه بما يحتاجه الطالب في منهجه.',
                    ],
                    [
                        'question' => 'هل تساعد الحصص في المراجعة قبل الاختبار أو في نافس؟',
                        'answer' => 'يمكن تخصيص الحصة لمراجعة وحدة مدرسية. وإذا كان ابنك في صف يُطبَّق فيه نافس (الثالث أو السادس الابتدائي أو الثالث المتوسط)، يمكن العمل على مهارات الرياضيات الأساسية، دون برنامج منفصل للاختبار.',
                    ],
                    [
                        'question' => 'كم سعر حصة الرياضيات؟',
                        'answer' => 'سعر الحصة الواحدة {price} ريالًا سعوديًا، لحصة مباشرة أونلاين مع معلم أو معلمة، وتشمل الشرح والتمارين والمتابعة.',
                    ],
                    [
                        'question' => 'كيف أحجز؟',
                        'answer' => 'عبر واتساب، أو اترك رقم جوالك والصف في النموذج الموجود في الصفحة وسنعاود التواصل معك.',
                    ],
                ],
            ],
            'read_also' => [
                'blog_slug' => 'online-math-tutor-saudi-arabia',
                'label' => 'مدرس رياضيات أونلاين في السعودية: كيف تساعد ابنك على تحسين مستواه؟',
            ],
        ],
        'en' => [
            'nav_label' => 'Mathematics',
            'title' => 'Online Math Tutor for the Saudi Curriculum | Inskola',
            'meta_description' => 'Book an online math tutor for elementary, intermediate and secondary students aligned with the Saudi Ministry curriculum. Live lesson for {price} SAR with practice and follow-up.',
            'keywords' => 'online math tutor Saudi Arabia, Saudi curriculum math, private math teacher online',
            'h1' => 'Online Math Tutor Aligned with the Saudi Curriculum',
            'intro' => 'Inskola helps elementary, intermediate and secondary students understand math through live online lessons with teachers familiar with the Ministry curriculum.',
            'body' => [
                [
                    'heading' => 'Why book a private math tutor?',
                    'text' => 'Math builds on earlier skills. A focused private lesson closes gaps before they affect exams.',
                ],
                [
                    'heading' => 'What each lesson includes',
                    'text' => 'Live explanation, Saudi-curriculum style examples, practice during the session, and simple notes for parents.',
                ],
                [
                    'heading' => 'Available stages',
                    'text' => 'Elementary, intermediate and secondary. Share your child’s grade when you contact us.',
                ],
            ],
            'bullets' => [
                'Live one-to-one online lessons',
                'Aligned with Ministry curriculum',
                'Practice focused on weak points',
                'Clear price: {price} SAR per lesson',
            ],
            'cta' => 'Book a math lesson',
            'whatsapp_text' => 'Hello, I want to book an online math lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'science' => [
        'type' => 'subject',
        'subject' => 'science',
        'stages' => ['elementary', 'intermediate', 'secondary'],
        'related' => ['science-elementary', 'math', 'elementary', 'intermediate'],
        'ar' => [
            'nav_label' => 'العلوم',
            'title' => 'مدرس علوم أونلاين للمنهج السعودي | إنسكولا',
            'meta_description' => 'مدرس علوم أونلاين لطلاب الابتدائي والمتوسط والثانوي في السعودية. حصص مباشرة وفق منهج وزارة التعليم بسعر {price} ريال للحصة.',
            'keywords' => 'مدرس علوم أونلاين, شرح علوم المنهج السعودي, معلم علوم خصوصي, حصص علوم أونلاين',
            'h1' => 'مدرس علوم أونلاين وفق المنهج السعودي',
            'intro' => 'نشرح مفاهيم العلوم بأسلوب مبسّط يناسب عمر الطالب، مع ربط الدرس بتمارين المنهج المدرسي في المرحلة الابتدائية والمتوسطة والثانوية.',
            'body' => [
                [
                    'heading' => 'شرح واضح بدل الحفظ فقط',
                    'text' => 'كثير من الطلاب يحفظون تعريفات العلوم دون فهم. في إنسكولا نركز على الفهم ثم التطبيق حتى يثبت الدرس.',
                ],
                [
                    'heading' => 'مناسب للاختبارات والواجبات',
                    'text' => 'يمكن توجيه الحصة لمراجعة درس محدد، حل واجب، أو التحضير لاختبار قريب.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة أونلاين',
                'للمرحلة الابتدائية والمتوسطة والثانوية',
                'تمارين ومتابعة بعد الشرح',
                '{price} ريال للحصة الواحدة',
            ],
            'cta' => 'احجز حصة علوم',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة علوم أونلاين عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Science',
            'title' => 'Online Science Tutor for the Saudi Curriculum | Inskola',
            'meta_description' => 'Online science tutoring for elementary, intermediate and secondary students in Saudi Arabia. Live lessons aligned with the Ministry curriculum for {price} SAR.',
            'keywords' => 'online science tutor Saudi, Saudi curriculum science, private science teacher',
            'h1' => 'Online Science Tutor Aligned with the Saudi Curriculum',
            'intro' => 'We explain science concepts clearly for elementary, intermediate and secondary students, with practice tied to school lessons.',
            'body' => [
                [
                    'heading' => 'Understanding before memorizing',
                    'text' => 'Lessons focus on understanding ideas first, then applying them through practice.',
                ],
                [
                    'heading' => 'Help with homework and exams',
                    'text' => 'Use a lesson to review a topic, finish homework, or prepare for an upcoming test.',
                ],
            ],
            'bullets' => [
                'Live online lessons',
                'Elementary, intermediate and secondary stages',
                'Practice and follow-up',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book a science lesson',
            'whatsapp_text' => 'Hello, I want to book an online science lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'english' => [
        'type' => 'subject',
        'subject' => 'english',
        'stages' => ['elementary', 'intermediate', 'secondary'],
        'related' => ['arabic', 'math', 'elementary', 'intermediate'],
        'ar' => [
            'nav_label' => 'اللغة الإنجليزية',
            'title' => 'مدرس إنجليزي أونلاين للمنهج السعودي | إنسكولا',
            'meta_description' => 'مدرس لغة إنجليزية أونلاين لطلاب الابتدائي والمتوسط والثانوي وفق المنهج السعودي. حصة مباشرة بـ {price} ريال مع تركيز على القراءة والكتابة والفهم.',
            'keywords' => 'مدرس إنجليزي أونلاين, شرح اللغة الإنجليزية للمنهج السعودي, معلم إنجليزي خصوصي السعودية',
            'h1' => 'مدرس إنجليزي أونلاين وفق المنهج السعودي',
            'intro' => 'نساعد الطالب على تطوير مهارات اللغة الإنجليزية بما يتوافق مع منهجه المدرسي، عبر حصص مباشرة منظمة ومناسبة لعمره.',
            'body' => [
                [
                    'heading' => 'دعم المنهج المدرسي أولاً',
                    'text' => 'نبدأ من دروس المدرسة والواجبات ثم نبني المهارات تدريجياً: المفردات، القراءة، الكتابة، والاستيعاب.',
                ],
                [
                    'heading' => 'حصة مناسبة لمستوى الطالب',
                    'text' => 'سواء كان الطالب مبتدئاً أو يحتاج دعماً قبل الاختبار، نضبط أسلوب الحصة حسب مستواه الحالي.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة أونلاين',
                'ملاءمة للمنهج السعودي',
                'تركيز على نقاط الضعف',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز حصة إنجليزي',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة لغة إنجليزية أونلاين عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'English',
            'title' => 'Online English Tutor for the Saudi Curriculum | Inskola',
            'meta_description' => 'Online English tutoring for elementary, intermediate and secondary Saudi students. Live lessons for {price} SAR focused on reading, writing, and understanding.',
            'keywords' => 'online English tutor Saudi Arabia, Saudi curriculum English, private English teacher',
            'h1' => 'Online English Tutor Aligned with the Saudi Curriculum',
            'intro' => 'We help students improve English skills in line with their school curriculum through structured live lessons.',
            'body' => [
                [
                    'heading' => 'School curriculum first',
                    'text' => 'Lessons start from school topics and homework, then build vocabulary, reading, and writing.',
                ],
                [
                    'heading' => 'Matched to the student’s level',
                    'text' => 'We adapt the lesson to beginners or exam-focused support as needed.',
                ],
            ],
            'bullets' => [
                'Live online lessons',
                'Aligned with Saudi curriculum',
                'Focus on weak points',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book an English lesson',
            'whatsapp_text' => 'Hello, I want to book an online English lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'arabic' => [
        'type' => 'subject',
        'subject' => 'arabic',
        'stages' => ['elementary', 'intermediate', 'secondary'],
        'related' => ['english', 'quran', 'elementary', 'intermediate'],
        'ar' => [
            'nav_label' => 'لغتي',
            'title' => 'مدرس لغتي أونلاين للمنهج السعودي | إنسكولا',
            'meta_description' => 'شرح لغتي أونلاين لطلاب الابتدائي والمتوسط والثانوي وفق منهج وزارة التعليم. حصص مباشرة مع معلم أو معلمة بسعر {price} ريال.',
            'keywords' => 'شرح لغتي, مدرس لغتي أونلاين, معلم عربي خصوصي, حصص لغتي المنهج السعودي',
            'h1' => 'مدرس لغتي أونلاين وفق المنهج السعودي',
            'intro' => 'نقدم حصصاً مباشرة لمادة لغتي تساعد الطالب على فهم النصوص، القواعد، والإملاء بطريقة مرتبطة بمنهجه المدرسي.',
            'body' => [
                [
                    'heading' => 'تحسين القراءة والكتابة معاً',
                    'text' => 'الحصة تجمع بين فهم المقروء وتمارين الكتابة حتى يتحسن الطالب في الواجبات والاختبارات.',
                ],
                [
                    'heading' => 'مناسب للابتدائي والمتوسط والثانوي',
                    'text' => 'نغطي احتياجات المرحلة الابتدائية والمتوسطة والثانوية، مع تبسيط الشرح حسب الصف.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة أونلاين',
                'تركيز على منهج لغتي',
                'تمارين قراءة وكتابة',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز حصة لغتي',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة لغتي أونلاين عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Arabic (Lughati)',
            'title' => 'Online Arabic Tutor for the Saudi Curriculum | Inskola',
            'meta_description' => 'Online Arabic (Lughati) lessons for elementary, intermediate and secondary students aligned with the Saudi curriculum. Live tutoring for {price} SAR.',
            'keywords' => 'online Arabic tutor Saudi, Lughati tutoring, Saudi curriculum Arabic',
            'h1' => 'Online Arabic Tutor Aligned with the Saudi Curriculum',
            'intro' => 'Live Arabic lessons that help students with reading comprehension, grammar, and writing tied to school work.',
            'body' => [
                [
                    'heading' => 'Reading and writing together',
                    'text' => 'Each lesson combines comprehension and writing practice for stronger school results.',
                ],
                [
                    'heading' => 'Elementary, intermediate and secondary',
                    'text' => 'We serve elementary, intermediate and secondary stages.',
                ],
            ],
            'bullets' => [
                'Live online lessons',
                'Focused on Lughati curriculum',
                'Reading and writing practice',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book an Arabic lesson',
            'whatsapp_text' => 'Hello, I want to book an online Arabic lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'quran' => [
        'type' => 'subject',
        'subject' => 'quran',
        'stages' => ['elementary', 'intermediate', 'secondary'],
        'related' => ['arabic', 'elementary', 'intermediate'],
        'ar' => [
            'nav_label' => 'القرآن الكريم',
            'title' => 'معلم قرآن أونلاين للأطفال | إنسكولا',
            'meta_description' => 'حصص قرآن كريم أونلاين لطلاب الابتدائي والمتوسط والثانوي مع معلمين ومعلمات مؤهلين. حصة مباشرة بـ {price} ريال عبر إنسكولا.',
            'keywords' => 'معلم قرآن أونلاين, حصص قرآن للأطفال, تحفيظ قرآن أونلاين السعودية',
            'h1' => 'حصص قرآن كريم أونلاين للأطفال',
            'intro' => 'نوفر حصصاً مباشرة آمنة لتلاوة وتحفيظ القرآن الكريم بأسلوب يناسب الطلاب في المرحلة الابتدائية والمتوسطة والثانوية.',
            'body' => [
                [
                    'heading' => 'بيئة مناسبة للأطفال',
                    'text' => 'الحصص مباشرة ومنظمة، مع اهتمام بتصحيح التلاوة وتشجيع الطالب دون ضغط.',
                ],
                [
                    'heading' => 'متابعة بسيطة لولي الأمر',
                    'text' => 'يمكنك معرفة ما راجعه الطالب وما يحتاج إلى تثبيت في الحصص التالية.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة أونلاين',
                'مناسبة للأطفال',
                'معلمون ومعلمات مؤهلون',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز حصة قرآن',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة قرآن كريم أونلاين عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Quran',
            'title' => 'Online Quran Tutor for Kids | Inskola',
            'meta_description' => 'Online Quran lessons for elementary, intermediate and secondary students with qualified teachers. Live session for {price} SAR with Inskola.',
            'keywords' => 'online Quran tutor Saudi, Quran lessons for kids, private Quran teacher online',
            'h1' => 'Online Quran Lessons for Children',
            'intro' => 'Safe live sessions for Quran recitation and memorization suited to elementary, intermediate and secondary students.',
            'body' => [
                [
                    'heading' => 'Child-friendly sessions',
                    'text' => 'Structured live lessons focused on correct recitation and encouragement.',
                ],
                [
                    'heading' => 'Simple parent follow-up',
                    'text' => 'Know what was reviewed and what needs reinforcement next time.',
                ],
            ],
            'bullets' => [
                'Live online lessons',
                'Suitable for children',
                'Qualified teachers',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book a Quran lesson',
            'whatsapp_text' => 'Hello, I want to book an online Quran lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'elementary' => [
        'type' => 'stage',
        'subject' => null,
        'stages' => ['elementary'],
        'related' => ['math-elementary', 'science-elementary', 'math', 'arabic', 'english', 'secondary'],
        'ar' => [
            'nav_label' => 'المرحلة الابتدائية',
            'title' => 'حصص خصوصية أونلاين للمرحلة الابتدائية | إنسكولا',
            'meta_description' => 'حصص خصوصية أونلاين لطلاب المرحلة الابتدائية في السعودية وفق منهج وزارة التعليم. رياضيات، لغتي، إنجليزي، علوم والمزيد بـ {price} ريال للحصة.',
            'keywords' => 'حصص خصوصية ابتدائي, مدرس خصوصي ابتدائي أونلاين, معلم خصوصي للمنهج السعودي ابتدائي',
            'h1' => 'حصص خصوصية أونلاين للمرحلة الابتدائية',
            'intro' => 'إنسكولا تقدم حصصاً مباشرة لطلاب الابتدائي مع معلمين ومعلمات يفهمون احتياجات هذه المرحلة ويثبّتون الدروس بأسلوب واضح.',
            'body' => [
                [
                    'heading' => 'مواد المرحلة الابتدائية المتوفرة',
                    'text' => 'الرياضيات، لغتي، اللغة الإنجليزية، العلوم، الدراسات الاجتماعية، والقرآن الكريم.',
                ],
                [
                    'heading' => 'كيف تحجز؟',
                    'text' => 'تواصل عبر واتساب أو نموذج الحجز، أخبرنا بالصف والمادة، ونرتب لك حصة مباشرة في وقت مناسب.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة فردية',
                'وفق منهج وزارة التعليم',
                'مناسبة لأطفال الابتدائي',
                '{price} ريال للحصة الواحدة',
            ],
            'cta' => 'احجز حصة للابتدائي',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة خصوصية للمرحلة الابتدائية عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Elementary',
            'title' => 'Online Private Tutoring for Elementary Students | Inskola',
            'meta_description' => 'Online private lessons for elementary students in Saudi Arabia aligned with the Ministry curriculum. Math, Arabic, English, Science and more for {price} SAR.',
            'keywords' => 'elementary private tutor Saudi, online elementary tutoring, Saudi curriculum elementary',
            'h1' => 'Online Private Lessons for Elementary Students',
            'intro' => 'Live lessons for elementary students with teachers who explain clearly and reinforce school topics.',
            'body' => [
                [
                    'heading' => 'Available elementary subjects',
                    'text' => 'Math, Arabic, English, Science, Social Studies, and Quran.',
                ],
                [
                    'heading' => 'How to book',
                    'text' => 'Contact us on WhatsApp or the booking form with grade and subject, and we schedule a live lesson.',
                ],
            ],
            'bullets' => [
                'Live one-to-one lessons',
                'Ministry curriculum aligned',
                'Designed for elementary students',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book an elementary lesson',
            'whatsapp_text' => 'Hello, I want to book an elementary private lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'intermediate' => [
        'type' => 'stage',
        'subject' => null,
        'stages' => ['intermediate'],
        'related' => ['math-intermediate', 'math', 'science', 'english', 'arabic', 'secondary'],
        'ar' => [
            'nav_label' => 'المرحلة المتوسطة',
            'title' => 'حصص خصوصية أونلاين للمرحلة المتوسطة | إنسكولا',
            'meta_description' => 'حصص خصوصية أونلاين لطلاب المرحلة المتوسطة في السعودية وفق منهج وزارة التعليم. مدرس خصوصي أونلاين بـ {price} ريال للحصة.',
            'keywords' => 'حصص خصوصية متوسط, مدرس خصوصي متوسط أونلاين, معلم خصوصي المرحلة المتوسطة السعودية',
            'h1' => 'حصص خصوصية أونلاين للمرحلة المتوسطة',
            'intro' => 'نساعد طلاب المتوسط على تثبيت المواد الأساسية عبر حصص مباشرة مركّزة وفق المنهج السعودي.',
            'body' => [
                [
                    'heading' => 'مواد المرحلة المتوسطة',
                    'text' => 'الرياضيات، العلوم، اللغة الإنجليزية، لغتي، الدراسات الاجتماعية، والقرآن الكريم.',
                ],
                [
                    'heading' => 'قبل الاختبارات أو طوال الترم',
                    'text' => 'يمكنك حجز حصة لمراجعة سريعة قبل الاختبار، أو ترتيب حصص منتظمة لتقوية المستوى خلال الترم.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة أونلاين',
                'شرح وفق المنهج السعودي',
                'مناسب للأول والثاني والثالث متوسط',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز حصة للمتوسط',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة خصوصية للمرحلة المتوسطة عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Intermediate',
            'title' => 'Online Private Tutoring for Intermediate Students | Inskola',
            'meta_description' => 'Online private lessons for intermediate students in Saudi Arabia aligned with the Ministry curriculum. Live tutoring for {price} SAR per lesson.',
            'keywords' => 'intermediate private tutor Saudi, online intermediate tutoring, Saudi curriculum intermediate',
            'h1' => 'Online Private Lessons for Intermediate Students',
            'intro' => 'Live focused lessons that help intermediate students strengthen core school subjects.',
            'body' => [
                [
                    'heading' => 'Available intermediate subjects',
                    'text' => 'Math, Science, English, Arabic, Social Studies, and Quran.',
                ],
                [
                    'heading' => 'Before exams or during the term',
                    'text' => 'Book a quick review before a test or regular lessons for ongoing improvement.',
                ],
            ],
            'bullets' => [
                'Live online lessons',
                'Saudi curriculum aligned',
                'Suitable for intermediate grades',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book an intermediate lesson',
            'whatsapp_text' => 'Hello, I want to book an intermediate private lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'secondary' => [
        'type' => 'stage',
        'subject' => null,
        'stages' => ['secondary'],
        'related' => ['math', 'science', 'english', 'arabic', 'intermediate'],
        'ar' => [
            'nav_label' => 'المرحلة الثانوية',
            'title' => 'مدرس ثانوي أونلاين | كل مواد الثانوي في المنهج السعودي | إنسكولا',
            'meta_description' => 'حصص خصوصية أونلاين مباشرة لطلاب الثانوي وفق منهج وزارة التعليم السعودي: رياضيات، فيزياء، كيمياء، أحياء، إنجليزي وغيرها. الحصة {price} ريال. احجز الآن.',
            'keywords' => 'مدرس ثانوي اونلاين, مدرس خصوصي ثانوي, دروس خصوصية ثانوي اونلاين, معلم ثانوي منهج سعودي',
            'h1' => 'مدرس ثانوي أونلاين لكل مواد المنهج السعودي',
            'intro' => 'إنسكولا تقدم حصصًا خصوصية مباشرة أونلاين لطلاب الأول والثاني والثالث الثانوي وفق منهج وزارة التعليم. تختار المادة والصف، ونرشّح لك المعلم المناسب، بنفس سعر باقي المراحل: {price} ريال للحصة.',
            'body' => [
                [
                    'heading' => 'المواد المتاحة لطلاب الثانوي',
                    'text' => 'نغطي كل مواد الثانوي في المنهج السعودي، مثل الرياضيات والفيزياء والكيمياء والأحياء واللغة الإنجليزية واللغة العربية. اكتب المادة التي تحتاجها عند الحجز، سواء كنت تدرس مقرر السنة الأولى المشتركة أو أحد المسارات.',
                ],
                [
                    'heading' => 'كيف تتم الحصة؟',
                    'text' => 'ترسل الصف والمادة عبر واتساب أو نموذج الحجز، فنرشّح لك المعلم المناسب ونتفق معك على الموعد. الحصة مباشرة أونلاين، وفيها شرح وأسئلة وتمارين على الدرس الذي تحتاجه.',
                ],
                [
                    'heading' => 'مذاكرة أولًا بأول ومراجعة قبل الاختبارات',
                    'text' => 'يمكن تخصيص الحصة لشرح درس جديد، أو معالجة ضعف في أساسيات سابقة، أو مراجعة وحدة قبل اختبار المدرسة أو نهاية الفصل.',
                ],
                [
                    'heading' => 'لماذا إنسكولا؟',
                    'text' => 'حصص مرتبطة بالمنهج السعودي، ومواعيد يُتفق عليها معك، وسعر واضح للحصة الواحدة، ومتابعة تساعد ولي الأمر على معرفة ما تم إنجازه.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة فردية أونلاين',
                'كل مواد الثانوي في المنهج السعودي',
                'مراجعة قبل الاختبارات',
                '{price} ريال للحصة الواحدة',
            ],
            'cta' => 'احجز حصة للثانوي',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة خصوصية للمرحلة الثانوية عبر إنسكولا (الحصة {price} ريال)',
            'faq' => [
                'heading' => 'أسئلة شائعة عن حصص الثانوي',
                'items' => [
                    [
                        'question' => 'كم سعر حصة الثانوي؟',
                        'answer' => 'سعر الحصة الواحدة {price} ريالًا سعوديًا، وهو نفس سعر المرحلتين الابتدائية والمتوسطة.',
                    ],
                    [
                        'question' => 'هل تغطون كل مواد الثانوي؟',
                        'answer' => 'نعم، كل مواد الثانوي في المنهج السعودي. اذكر المادة والصف عند الحجز لنرشّح المعلم المناسب.',
                    ],
                    [
                        'question' => 'هل الحصص مباشرة أم مسجلة؟',
                        'answer' => 'الحصص مباشرة أونلاين مع المعلم، ويمكنك السؤال أثناء الحصة.',
                    ],
                    [
                        'question' => 'هل يمكن المراجعة قبل الاختبار؟',
                        'answer' => 'نعم، يمكن تخصيص الحصة لمراجعة درس أو وحدة قبل اختبار المدرسة.',
                    ],
                    [
                        'question' => 'كيف أحجز؟',
                        'answer' => 'عبر واتساب، أو اترك رقم جوالك والصف في النموذج الموجود في الصفحة وسنعاود التواصل معك.',
                    ],
                ],
            ],
        ],
        'en' => [
            'nav_label' => 'Secondary Stage',
            'title' => 'Online Secondary Tutor | All Secondary Subjects in the Saudi Curriculum | Inskola',
            'meta_description' => 'Live online private lessons for secondary students aligned with the Saudi Ministry of Education curriculum: math, physics, chemistry, biology, English and more. Lesson price {price} SAR. Book now.',
            'keywords' => 'online secondary tutor, private secondary tutor, online secondary tutoring, secondary teacher Saudi curriculum',
            'h1' => 'Online Secondary Tutor for All Saudi Curriculum Subjects',
            'intro' => 'Inskola offers live online private lessons for students in the first, second and third secondary grades, aligned with the Ministry of Education curriculum. Choose the subject and grade, and we recommend the right teacher, at the same price as the other stages: {price} SAR per lesson.',
            'body' => [
                [
                    'heading' => 'Subjects available for secondary students',
                    'text' => 'We cover all secondary subjects in the Saudi curriculum, such as math, physics, chemistry, biology, English and Arabic. Write the subject you need when booking, whether you study the first-year common curriculum or one of the tracks.',
                ],
                [
                    'heading' => 'How does the lesson work?',
                    'text' => 'Send the grade and subject via WhatsApp or the booking form, and we recommend the right teacher and agree on a time with you. The lesson is live online, with explanation, questions and practice on the topic you need.',
                ],
                [
                    'heading' => 'Steady study and review before exams',
                    'text' => 'The lesson can focus on explaining a new topic, fixing gaps in earlier basics, or reviewing a unit before a school exam or the end of term.',
                ],
                [
                    'heading' => 'Why Inskola?',
                    'text' => 'Lessons tied to the Saudi curriculum, times agreed with you, a clear price per lesson, and follow-up that helps parents know what was covered.',
                ],
            ],
            'bullets' => [
                'Live one-to-one online lessons',
                'All secondary subjects in the Saudi curriculum',
                'Review before exams',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book a secondary lesson',
            'whatsapp_text' => 'Hello, I want to book a private lesson for the secondary stage with Inskola ({price} SAR per lesson)',
            'faq' => [
                'heading' => 'Frequently asked questions about secondary lessons',
                'items' => [
                    [
                        'question' => 'How much does a secondary lesson cost?',
                        'answer' => 'One lesson costs {price} Saudi riyals, the same price as the elementary and intermediate stages.',
                    ],
                    [
                        'question' => 'Do you cover all secondary subjects?',
                        'answer' => 'Yes, all secondary subjects in the Saudi curriculum. Mention the subject and grade when booking so we can recommend the right teacher.',
                    ],
                    [
                        'question' => 'Are the lessons live or recorded?',
                        'answer' => 'Lessons are live online with the teacher, and you can ask questions during the lesson.',
                    ],
                    [
                        'question' => 'Can the lesson be used for review before an exam?',
                        'answer' => 'Yes, the lesson can focus on reviewing a topic or unit before a school exam.',
                    ],
                    [
                        'question' => 'How do I book?',
                        'answer' => 'Via WhatsApp, or leave your mobile number and grade in the form on this page and we will contact you.',
                    ],
                ],
            ],
        ],
    ],

    'math-elementary' => [
        'type' => 'combo',
        'subject' => 'math',
        'stages' => ['elementary'],
        // Small line under the hero booking buttons: "الحصة الأولى تجريبية مجانية" (this page only).
        'hero_trial_note' => true,
        'related' => ['math', 'math-intermediate', 'elementary', 'science-elementary'],
        'ar' => [
            'nav_label' => 'رياضيات ابتدائي',
            'title' => 'مدرس رياضيات ابتدائي أونلاين للمنهج السعودي | إنسكولا',
            'meta_description' => 'مدرس رياضيات ابتدائي أونلاين في حصة مباشرة: تأسيس وشرح وتمارين وفق المنهج السعودي، من الأول إلى السادس. الحصة {price} ريال. احجز الآن.',
            'keywords' => 'مدرس رياضيات للمرحلة الابتدائية, شرح رياضيات ابتدائي, معلم رياضيات خصوصي ابتدائي أونلاين',
            'h1' => 'مدرس رياضيات للمرحلة الابتدائية أونلاين',
            'intro' => 'حصص رياضيات مباشرة تساعد طلاب الابتدائي على فهم العمليات الأساسية وبناء ثقة قبل الواجبات والاختبارات.',
            'body' => [
                [
                    'heading' => 'مناسب لصفوف الابتدائي',
                    'text' => 'سواء كان الطالب في الصفوف الأولى أو العليا من الابتدائي، نضبط الشرح حسب الصف والدرس المطلوب.',
                ],
                [
                    'heading' => 'طريقة الحجز',
                    'text' => 'أرسل صف الطالب والدرس الذي يحتاج مساعدة، واحجز حصة مباشرة عبر واتساب أو نموذج التواصل.',
                ],
            ],
            'bullets' => [
                'شرح مبسّط حسب عمر الطالب',
                'تمارين أثناء الحصة',
                'وفق المنهج السعودي',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز رياضيات ابتدائي',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة رياضيات للمرحلة الابتدائية عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Elementary Math',
            'title' => 'Online Elementary Math Tutor | Inskola',
            'meta_description' => 'Online math tutor for elementary students in Saudi Arabia. Ministry curriculum aligned lessons with practice for {price} SAR.',
            'keywords' => 'elementary math tutor online Saudi, private math teacher elementary',
            'h1' => 'Online Math Tutor for Elementary Students',
            'intro' => 'Live math lessons that help elementary students understand basics and gain confidence before homework and exams.',
            'body' => [
                [
                    'heading' => 'Matched to elementary grades',
                    'text' => 'We adapt the explanation to the student’s grade and the exact school topic.',
                ],
                [
                    'heading' => 'How to book',
                    'text' => 'Share the grade and topic, then book a live lesson via WhatsApp or the contact form.',
                ],
            ],
            'bullets' => [
                'Age-appropriate explanation',
                'Practice during the lesson',
                'Saudi curriculum aligned',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book elementary math',
            'whatsapp_text' => 'Hello, I want to book an elementary math lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'math-intermediate' => [
        'type' => 'combo',
        'subject' => 'math',
        'stages' => ['intermediate'],
        'related' => ['math', 'math-elementary', 'intermediate', 'science'],
        'ar' => [
            'nav_label' => 'رياضيات متوسط',
            'title' => 'مدرس رياضيات للمرحلة المتوسطة أونلاين | إنسكولا',
            'meta_description' => 'مدرس رياضيات أونلاين لطلاب المتوسط وفق المنهج السعودي. حصص مباشرة لحل الضعف قبل الاختبارات بسعر {price} ريال.',
            'keywords' => 'مدرس رياضيات للمرحلة المتوسطة, شرح رياضيات متوسط, معلم رياضيات خصوصي متوسط أونلاين',
            'h1' => 'مدرس رياضيات للمرحلة المتوسطة أونلاين',
            'intro' => 'نركز على مفاهيم المتوسط مثل الجبر والهندسة والكسور والمعادلات عبر حصص مباشرة مرتبطة بالمنهج المدرسي.',
            'body' => [
                [
                    'heading' => 'تقوية قبل الاختبارات',
                    'text' => 'يمكن تخصيص الحصة لمراجعة وحدة كاملة أو حل نماذج وأسئلة متكررة يخطئ فيها الطالب.',
                ],
                [
                    'heading' => 'متابعة واضحة',
                    'text' => 'يعرف ولي الأمر ما تم شرحه وما يحتاج إلى تمرين إضافي في الحصة التالية.',
                ],
            ],
            'bullets' => [
                'حصص مباشرة فردية',
                'تركيز على منهج المتوسط',
                'تمارين وأسئلة تطبيقية',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز رياضيات متوسط',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة رياضيات للمرحلة المتوسطة عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Intermediate Math',
            'title' => 'Online Intermediate Math Tutor | Inskola',
            'meta_description' => 'Online math tutor for intermediate students aligned with the Saudi curriculum. Live lessons for {price} SAR.',
            'keywords' => 'intermediate math tutor online Saudi, private math teacher intermediate',
            'h1' => 'Online Math Tutor for Intermediate Students',
            'intro' => 'Live lessons focused on intermediate math topics tied directly to school curriculum needs.',
            'body' => [
                [
                    'heading' => 'Exam-focused support',
                    'text' => 'Use a lesson to review a unit or practice the question types your child struggles with.',
                ],
                [
                    'heading' => 'Clear follow-up',
                    'text' => 'Parents know what was covered and what needs more practice next time.',
                ],
            ],
            'bullets' => [
                'Live one-to-one lessons',
                'Intermediate curriculum focus',
                'Applied practice questions',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book intermediate math',
            'whatsapp_text' => 'Hello, I want to book an intermediate math lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

    'science-elementary' => [
        'type' => 'combo',
        'subject' => 'science',
        'stages' => ['elementary'],
        'related' => ['science', 'elementary', 'math-elementary'],
        'ar' => [
            'nav_label' => 'علوم ابتدائي',
            'title' => 'مدرس علوم للمرحلة الابتدائية أونلاين | إنسكولا',
            'meta_description' => 'مدرس علوم أونلاين لطلاب الابتدائي وفق منهج وزارة التعليم السعودية. حصة مباشرة بـ {price} ريال مع شرح مبسّط وتمارين.',
            'keywords' => 'مدرس علوم للمرحلة الابتدائية, شرح علوم ابتدائي, معلم علوم خصوصي أونلاين',
            'h1' => 'مدرس علوم للمرحلة الابتدائية أونلاين',
            'intro' => 'نشرح دروس العلوم لطلاب الابتدائي بلغة قريبة من عمرهم، مع ربط الشرح بأمثلة وتمارين المنهج.',
            'body' => [
                [
                    'heading' => 'فهم المفاهيم الأساسية',
                    'text' => 'الحصة تساعد الطالب على استيعاب الفكرة بدل حفظ النص فقط، مما يحسّن أداءه في الواجبات والاختبارات.',
                ],
                [
                    'heading' => 'احجز خلال دقائق',
                    'text' => 'تواصل معنا بالصف والدرس المطلوب، ونرتب حصة مباشرة في أقرب وقت مناسب.',
                ],
            ],
            'bullets' => [
                'شرح مبسّط للأطفال',
                'وفق المنهج السعودي',
                'تمارين أثناء الحصة',
                '{price} ريال للحصة',
            ],
            'cta' => 'احجز علوم ابتدائي',
            'whatsapp_text' => 'السلام عليكم، أرغب بحجز حصة علوم للمرحلة الابتدائية عبر إنسكولا (الحصة {price} ريال)',
        ],
        'en' => [
            'nav_label' => 'Elementary Science',
            'title' => 'Online Elementary Science Tutor | Inskola',
            'meta_description' => 'Online science tutor for elementary students aligned with the Saudi Ministry curriculum. Live lesson for {price} SAR.',
            'keywords' => 'elementary science tutor online Saudi, private science teacher elementary',
            'h1' => 'Online Science Tutor for Elementary Students',
            'intro' => 'Age-appropriate live science lessons tied to the Saudi elementary curriculum.',
            'body' => [
                [
                    'heading' => 'Understand core ideas',
                    'text' => 'We focus on understanding concepts, not only memorizing text.',
                ],
                [
                    'heading' => 'Book in minutes',
                    'text' => 'Share the grade and topic and we schedule a live lesson.',
                ],
            ],
            'bullets' => [
                'Child-friendly explanation',
                'Saudi curriculum aligned',
                'Practice during the lesson',
                '{price} SAR per lesson',
            ],
            'cta' => 'Book elementary science',
            'whatsapp_text' => 'Hello, I want to book an elementary science lesson with Inskola ({price} SAR per lesson)',
        ],
    ],

];
