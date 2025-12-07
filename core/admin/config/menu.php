<?php

return [
    'admin' => [
        'menu' => [
            [
                'title' => 'Dashboard',
                'link' => 'admin.dashboard',
                'icon' => 'ph ph-house',
            ],
            [
                'title' => 'Manage Users',
                'link' => 'admin.users',
                'icon' => 'ph ph-users-three',
                'parent_menu' => true,
                'parent' => 'admin/users',
                'submenus' => [
                    ['title' => 'Users', 'link' => 'admin.users.index'],
                    ['title' => 'Send Notification', 'link' => 'admin.users.notifications.index'],
                ],
            ],
            [
                'title' => 'Manage Quizzes',
                'link' => 'admin.quizzes',
                'icon' => 'ph ph-question-mark',
                'parent' => 'admin/quizzes',
                'parent_menu' => true,
                'submenus' => [
                    ['title' => 'Category', 'link' => 'admin.quiz-categories.index'],
                    [
                        'title' => 'Quizzes',
                        'link' => 'admin.quizzes.index',
                    ],
                ],
            ],
            [
                'title' => 'Manage Contests',
                'link' => 'admin.contests',
                'icon' => 'ph ph-seal-question',
                'parent' => 'admin/contests',
                'parent_menu' => true,
                'submenus' => [
                    ['title' => 'Category', 'link' => 'admin.contest-categories.index'],
                    [
                        'title' => 'Contests',
                        'link' => 'admin.contests.index',
                    ],
                    [
                        'title' => 'Winners',
                        'link' => 'admin.winners.index',
                    ],
                ],
            ],
            [
                'title' => 'Badges',
                'link' => 'admin.badges.index',
                'icon' => 'ph ph-shield-check',
            ],
            [
                'title' => 'Payments',
                'link' => 'admin.payments.index',
                'icon' => 'ph ph-currency-circle-dollar',
            ],
            [
                'title' => 'Deposits',
                'link' => 'admin.deposits.index',
                'icon' => 'ph ph-bank',
            ],
            [
                'title' => 'Withdrawals',
                'link' => 'admin.withdrawals.index',
                'icon' => 'ph ph-wallet',
            ],
            [
                'title' => 'Contact',
                'link' => 'admin.contacts.index',
                'icon' => 'ph ph-address-book',
            ],
            [
                'title' => 'Subscription',
                'link' => 'admin.subscriptions.index',
                'icon' => 'ph ph-unite-square',
            ],
            [
                'title' => 'Support Tickets',
                'link' => 'admin.support-tickets.index',
                'icon' => 'ph ph-ticket',
            ],
            [
                'title' => 'Admin Users',
                'link' => 'admin.admins*',
                'icon' => 'ph ph-users',
                'parent' => 'admin/admins',
                'parent_menu' => true,
                'submenus' => [
                    ['title' => 'Roles', 'link' => 'admin.admin-roles.index'],
                    ['title' => 'Admin Users', 'link' => 'admin.admins.index'],
                ],
            ],
            [
                'title' => 'Reports',
                'link' => 'admin.reports*',
                'icon' => 'ph ph-microsoft-excel-logo',
                'parent' => 'admin/reports',
                'parent_menu' => true,
                'submenus' => [
                    ['title' => 'Quiz', 'link' => 'admin.reports.quizzes'],
                    ['title' => 'Contests', 'link' => 'admin.reports.contests'],
                    ['title' => 'Contest Participants', 'link' => 'admin.reports.contest-participants'],
                    ['title' => 'Transactions', 'link' => 'admin.reports.transactions'],
                    ['title' => 'Buy Coins', 'link' => 'admin.reports.buy_coins'],
                    ['title' => 'Withdrawals', 'link' => 'admin.reports.withdrawals'],
                    ['title' => 'Login Log', 'link' => 'admin.reports.login_log'],
                ],
            ],
            [
                'title' => 'Settings',
                'link' => 'admin.settings.index',
                'icon' => 'ph ph-gear',
                'parent' => 'admin/settings',
                'parent_menu' => true,
                'submenus' => [
                    [
                        'title' => 'System Settings',
                        'parent' => 'system',
                        'submenus' => [
                            [
                                'title' => 'General Settings',
                                'link' => 'admin.settings.app.index',
                                'icon' => 'ph ph-gear',
                                'text' => 'Configure basic system settings',
                            ],
                            [
                                'title' => 'System Configuration',
                                'link' => 'admin.settings.system-configurations.index',
                                'icon' => 'ph ph-wrench',
                                'text' => 'Adjust core system configuration settings.',
                            ],
                            [
                                'title' => 'Cron Job Settings',
                                'link' => 'admin.settings.task-schedules.index',
                                'icon' => 'ph ph-briefcase',
                                'text' => 'Configure cron jobs for automated tasks in the system.',
                            ],
                            [
                                'title' => 'Maintenance Mode',
                                'link' => 'admin.settings.maintenance.index',
                                'icon' => 'ph ph-gear-fine',
                                'text' => 'Enable or disable maintenance mode for the site.',
                            ],
                            [
                                'title' => 'GDPR Cookie',
                                'link' => 'admin.settings.gdpr-cookies.index',
                                'icon' => 'ph ph-cookie',
                                'text' => 'Manage GDPR compliance for cookies and data privacy.',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Finance Settings',
                        'parent' => 'finance',
                        'submenus' => [
                            [
                                'title' => 'Currency',
                                'link' => 'admin.settings.currencies.index',
                                'icon' => 'ph ph-credit-card',
                                'text' => 'Manage available currencies for transactions.',
                            ],
                            [
                                'title' => 'Payment Gateways',
                                'link' => 'admin.settings.payment-methods.index',
                                'icon' => 'ph ph-credit-card',
                                'text' => 'Configure payment gateway options for transactions.',
                            ],
                            [
                                'title' => 'Withdrawals Methods',
                                'link' => 'admin.settings.withdraw-methods.index',
                                'icon' => 'ph ph-wallet',
                                'text' => 'Manage available withdrawal methods for users.',
                            ],
                        ],
                    ],
                    [
                        'title' => 'User Settings',
                        'parent' => 'user-settings',
                        'submenus' => [
                            [
                                'title' => 'Notification Settings',
                                'link' => 'admin.settings.notification.services',
                                'icon' => 'ph ph-bell',
                                'text' => 'Manage notification preferences for users',
                            ],
                            [
                                'title' => 'KYC Setting',
                                'link' => 'admin.settings.kyc-forms.index',
                                'icon' => 'ph ph-user-gear',
                                'text' => 'Configure KYC (Know Your Customer) settings.',
                            ],
                            [
                                'title' => 'Social Login Settings',
                                'link' => 'admin.settings.socialites.index',
                                'icon' => 'ph ph-sign-in',
                                'text' => 'Enable or disable social media login options.',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Quiz Settings',
                        'parent' => 'quiz-settings',
                        'submenus' => [
                            [
                                'title' => 'Coin Settings',
                                'link' => 'admin.settings.coin-settings.index',
                                'icon' => 'ph ph-coins',
                                'text' => 'Configure settings related to supported coins and token display',
                            ],
                            [
                                'title' => 'Ranking Settings',
                                'link' => 'admin.settings.quiz-ranking-settings.index',
                                'icon' => 'ph ph-trophy',
                                'text' => 'Configure settings related to supported quiz ranking levels',
                            ],
                        ],
                    ],
                    [
                        'title' => 'SEO & Meta',
                        'parent' => 'seo',
                        'submenus' => [
                            [
                                'title' => 'SEO Configuration',
                                'link' => 'admin.settings.seo.index.page',
                                'icon' => 'ph ph-google-chrome-logo',
                                'text' => 'Adjust SEO-related settings for better search engine ranking.',
                            ],
                            [
                                'title' => 'Sitemap XML',
                                'link' => 'admin.settings.seo.sitemap',
                                'icon' => 'ph ph-map-trifold',
                                'text' => 'Manage and generate XML sitemaps for SEO.',
                            ],
                            [
                                'title' => 'Robots TXT',
                                'link' => 'admin.settings.seo.robots',
                                'icon' => 'ph ph-robot',
                                'text' => 'Configure the robots.txt file for web crawlers.',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Theme Settings',
                        'parent' => 'theme',
                        'submenus' => [
                            [
                                'title' => 'Manage Frontend',
                                'link' => 'admin.settings.frontend-sections.index',
                                'icon' => 'ph ph-file-html',
                                'text' => 'Manage and update the frontend interface.',
                            ],
                            [
                                'title' => 'Manage Pages',
                                'link' => 'admin.settings.pages.index',
                                'icon' => 'ph ph-file-text',
                                'text' => 'Manage and edit different pages on the website.',
                            ],
                            [
                                'title' => 'Logo and Favicon',
                                'link' => 'admin.settings.logo-favicon.index',
                                'icon' => 'ph ph-intersect',
                                'text' => "Set up and manage the website's logo and favicon.",
                            ],
                            [
                                'title' => 'PWA',
                                'link' => 'admin.settings.pwa.index',
                                'icon' => 'ph ph-intersect',
                                'text' => 'Set up and manage your PWA settings.',
                            ],
                            [
                                'title' => 'Custom CSS',
                                'link' => 'admin.settings.custom-css.index',
                                'icon' => 'ph ph-file-css',
                                'text' => "Apply custom CSS to modify the site's appearance.",
                            ],
                        ],
                    ],
                    [
                        'title' => 'Integration Settings',
                        'parent' => 'integration',
                        'submenus' => [
                            [
                                'title' => 'Services Settings',
                                'link' => 'admin.settings.services.index',
                                'icon' => 'ph ph-package',
                                'text' => 'Configure currency layer API and Mapbox API token settings',
                            ],
                            [
                                'title' => 'AI Integration Settings',
                                'link' => 'admin.settings.ai-settings.index',
                                'icon' => 'ph ph-brain',
                                'text' => 'Manage and configure AI model integrations and their API connections.',
                            ],
                            [
                                'title' => 'Extensions',
                                'link' => 'admin.settings.extensions.index',
                                'icon' => 'ph ph-puzzle-piece',
                                'text' => 'Manage available extensions for the system.',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Localization',
                        'parent' => 'localization',
                        'submenus' => [
                            [
                                'title' => 'Language',
                                'link' => 'admin.settings.languages.index',
                                'icon' => 'ph ph-globe',
                                'text' => 'Configure language settings for the website.',
                            ],
                            [
                                'title' => 'Social Medias',
                                'link' => 'admin.settings.social-medias.index',
                                'icon' => 'ph ph-aperture',
                                'text' => 'Manage available social media options.',
                            ],
                        ],
                    ],
                    [
                        'title' => 'Navigation',
                        'parent' => 'navigation',
                        'submenus' => [
                            [
                                'title' => 'Menu',
                                'link' => 'admin.settings.menus.index',
                                'icon' => 'ph ph-list',
                                'text' => 'Manage the main navigation menu',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Extras',
                'link' => 'admin.extras*',
                'icon' => 'ph ph-aperture',
                'parent' => 'admin/extras',
                'parent_menu' => true,
                'submenus' => [
                    ['title' => 'App Info', 'link' => 'admin.extras.application-info'],
                    ['title' => 'Update', 'link' => 'admin.extras.application-update'],
                ],
            ],
        ],
    ],
];
