<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
| Everything shown on the site lives here. Edit this file to update your
| portfolio — no need to touch the Blade views.
*/

return [

    'name' => 'Varshil Kodinariya',
    'role' => 'Full-Stack Developer',
    'tagline' => 'I build Laravel web apps and React Native mobile apps, from first idea to a live release.',
    'intro' => 'Freelance full-stack developer with 1.5 years of production experience at Omeecron Solutions. I build back ends in PHP/Laravel, cross-platform iOS and Android apps in React Native, and Firebase-powered products, and I handle deployment so your project actually goes live.',
    'location' => 'India · Working with clients worldwide',
    'available' => true,
    'availability_text' => 'Available for freelance projects',

    'email' => 'kodinariyavarshil55@gmail.com',
    'phone' => '+91 7046780955',
    'whatsapp' => '917046780955', // digits only, used for wa.me link
    'photo' => 'images/varshil-cutout.webp', // shown on the page (transparent background)
    'photo_share' => 'images/varshil.jpg', // used for link previews (WhatsApp, LinkedIn…)
    'resume' => '/Varshil_Kodinariya_Resume.pdf', // put the PDF in /public

    'socials' => [
        'GitHub' => 'https://github.com/varshilkodinariya551-prog',
        'PoloPrompt' => 'https://poloprompt.com',
        // 'LinkedIn' => 'https://www.linkedin.com/in/your-handle',
    ],

    'stats' => [
        ['value' => '1.5+', 'label' => 'Years in production'],
        ['value' => '4+', 'label' => 'Apps & sites built'],
        ['value' => 'iOS · Android · Web', 'label' => 'Platforms'],
    ],

    'services' => [
        [
            'icon' => 'server',
            'title' => 'Laravel Web Applications',
            'text' => 'Custom web apps, admin panels and dashboards in PHP/Laravel with role-based access, clean CRUD and solid database design.',
        ],
        [
            'icon' => 'phone',
            'title' => 'React Native Mobile Apps',
            'text' => 'One codebase for iOS and Android: e-commerce, booking and business apps with smooth navigation and real-time data.',
        ],
        [
            'icon' => 'api',
            'title' => 'REST APIs & Back Ends',
            'text' => 'Secure REST APIs for your mobile or web front end, with authentication, validation and documented endpoints.',
        ],
        [
            'icon' => 'lock',
            'title' => 'Firebase & Authentication',
            'text' => 'Google, Facebook, phone OTP and email/password sign-in, plus Firebase database and cloud storage set up properly.',
        ],
        [
            'icon' => 'rocket',
            'title' => 'Deployment & CI/CD',
            'text' => 'Hosting setup, custom domains and automated build/deploy pipelines so updates ship without manual work.',
        ],
        [
            'icon' => 'wrench',
            'title' => 'Bug Fixes & New Features',
            'text' => 'Already have a Laravel or React Native project? I can fix issues, add features and keep it maintained.',
        ],
    ],

    'skills' => [
        'Back end' => ['PHP', 'Laravel', 'REST APIs', 'SQL / MySQL', 'Role-based access control'],
        'Mobile & front end' => ['React Native (CLI)', 'JavaScript', 'HTML', 'CSS'],
        'Firebase' => ['Authentication', 'Database', 'Cloud Storage'],
        'Tools & workflow' => ['Git', 'GitLab', 'Buddy.Works CI/CD', 'Jira', 'Notion', 'Hostinger', 'Agile'],
    ],

    'experience' => [
        [
            'role' => 'Software Engineer (Full-Stack)',
            'company' => 'Omeecron Solutions',
            'period' => '1.5 years',
            'points' => [
                'Designed, built and maintained PHP/Laravel back-end features for live production applications serving real users.',
                'Developed cross-platform iOS and Android features in React Native, along with web front-end functionality.',
                'Owned features end to end, from implementation through release.',
                'Automated build and deployment workflows with Buddy.Works CI/CD; managed source control in GitLab.',
                'Contributed to an AI training project, supporting the training and improvement of AI models.',
                'Planned work in Jira and documented decisions in Notion to meet delivery deadlines.',
            ],
        ],
    ],

    'projects' => [
        [
            'title' => 'PoloPrompt: AI Prompt Library',
            'badge' => 'Live',
            'stack' => ['Web', 'Hostinger', 'Custom domain'],
            'text' => 'A public website of ready-to-use prompts for AI image generation. I designed, built and launched it, handling the full lifecycle through to production hosting.',
            'links' => ['Visit site' => 'https://poloprompt.com'],
        ],
        [
            'title' => 'E-Commerce Mobile App',
            'badge' => 'iOS & Android',
            'stack' => ['React Native CLI', 'Firebase'],
            'text' => 'Full-featured shopping app with separate User and Admin roles. Google, Facebook, phone and email sign-in; category browsing, search, sort, filters, favorites, addresses and profiles; admin CRUD for categories and products.',
            'links' => [],
        ],
        [
            'title' => 'Hospital Management System',
            'badge' => 'Laravel',
            'stack' => ['PHP', 'Laravel', 'MySQL'],
            'text' => 'Role-based system with separate Admin, Doctor and Patient panels. Patients book appointments online and doctors manage digital prescriptions.',
            'links' => ['Source code' => 'https://github.com/varshilkodinariya551-prog/HPMS'],
        ],
        [
            'title' => 'Movie Booking System',
            'badge' => 'Web',
            'stack' => ['HTML', 'CSS', 'JavaScript'],
            'text' => 'Booking flow covering cinema, movie, showtime and seat selection, plus an admin module to manage cinemas, movies and schedules.',
            'links' => [],
        ],
    ],

    'process' => [
        ['title' => 'Discuss', 'text' => 'Tell me what you need. I reply within 24 hours with questions and a clear scope.'],
        ['title' => 'Plan & quote', 'text' => 'You get a timeline, milestones and a fixed quote before any work starts.'],
        ['title' => 'Build', 'text' => 'Regular progress updates and demo builds so you see the work as it happens.'],
        ['title' => 'Launch & support', 'text' => 'I deploy to your server or the app stores and stay available for fixes.'],
    ],

    'education' => [
        ['title' => 'B.Tech, Computer Engineering', 'place' => 'P.P. Savani University', 'period' => '2022 – 2026'],
        ['title' => 'React Native Development (Certification)', 'place' => 'Bitkhanan IT Education', 'period' => '2023 – 2024'],
    ],

    'languages' => ['English', 'Hindi', 'Gujarati'],

    'budgets' => ['Under $500', '$500 – $1,500', '$1,500 – $5,000', '$5,000+', 'Not sure yet'],
];
