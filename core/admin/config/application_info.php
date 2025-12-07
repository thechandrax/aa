<?php

return [
    'company_info' => [
        'name' => 'Quizix',
        'email' => 'support@quizix.com',
        'phone' => '+123 456 789',
        'website' => 'www.quizix.com',
        'description' => 'We understand that business can be chaotic. That’s where we come in. We’re focused on adding some much-needed balance to the mix.',
    ],
    'frontend_url' => 'http://localhost:3000',
    'KYC_approval_time' => '3-5 business days', // in minutes
    'timezone' => 'UTC',
    'theme' => [
        'primary_color' => '#008744',
        'secondary_color' => '#FFA700',
    ],
    'logo_favicon' => [
        'logo_light' => '/assets/client/logo.svg',
        'logo_dark' => '/assets/client/logo.svg',
        'favicon' => '/assets/client/logo.svg',
    ],
    'address' => [
        'country' => 'United States',
        'state' => 'California',
        'city' => 'Los Angeles',
        'postal_code' => '90001',
        'address' => '1600 Amphitheatre Parkway, Mountain View, CA 94044',
        'location' => 'https://maps.app.goo.gl/GZ9YQZa2v15d1LhY7',
    ],
    'coins' => [
        'score_ratio' => [
            'coin' => 1,
            'score' => 10, // 1 coin = 10 score
        ],
        'usd_ratio' => [
            'usd' => 1,
            'coin' => 50, // 1 coin = 100 USD
        ],
        'initial_balance' => 500, // Initial balance in coins
    ],

    'referral' => [
        'joining' => 100, // Referral joining bonus in coins
    ],

    'social_medias' => [
        [
            'id' => 1,
            'name' => 'Facebook',
            'link' => 'https://www.facebook.com/jhon.doe',
            'icon' => 'ph ph-facebook-logo',
        ],
        [
            'id' => 2,
            'name' => 'Linkedin',
            'link' => 'https://linkedin.com/jhon_doe',
            'icon' => 'ph ph-linkedin-logo',
        ],
        [
            'id' => 3,
            'name' => 'Twitter',
            'link' => 'https://www.twitter.com/jhon_doe',
            'icon' => 'ph ph-twitter-logo',
        ],
        [
            'id' => 4,
            'name' => 'Instagram',
            'link' => 'https://www.instagram.com/jhon_doe',
            'icon' => 'ph ph-instagram-logo',
        ],
        [
            'id' => 5,
            'name' => 'Youtube',
            'link' => 'https://www.youtube.com/jhon_doe',
            'icon' => 'ph ph-youtube-logo',
        ],
        [
            'id' => 6,
            'name' => 'Tiktok',
            'link' => 'https://www.tiktok.com/jhon_doe',
            'icon' => 'ph ph-tiktok-logo',
        ],
    ],

    'otp' => [
        'expire_time' => 1,
        'digit_range' => [10000, 99999],
    ],

    'defaultCurrency' => [],

    'auth_providers' => [
        [
            'id' => 'google',
            'name' => 'Google',
            'is_enabled' => true,
        ],
        [
            'id' => 'facebook',
            'name' => 'Facebook',
            'is_enabled' => false,
        ],
        [
            'id' => 'github',
            'name' => 'Github',
            'is_enabled' => false,
        ],
        [
            'id' => 'twitter',
            'name' => 'Twitter',
            'is_enabled' => false,
        ],
        [
            'id' => 'linkedin',
            'name' => 'Linkedin',
            'is_enabled' => false,
        ],
    ],

    'quiz_ranking_levels' => [
        [
            'min_score' => 0,
            'max_score' => 99,
            'title' => 'Newbie',
        ],
        [
            'min_score' => 100,
            'max_score' => 199,
            'title' => 'Beginner',
        ],
        [
            'min_score' => 200,
            'max_score' => 499,
            'title' => 'Intermediate',
        ],
        [
            'min_score' => 500,
            'max_score' => 999,
            'title' => 'Advanced',
        ],
        [
            'min_score' => 1000,
            'max_score' => 9999,
            'title' => 'Expert Quiz Master',
        ],
    ],

    'footer_text' => 'All rights reserved.',
    'auth_left_sidebar_image' => '/assets/client/sign-in-img.webp',
];
