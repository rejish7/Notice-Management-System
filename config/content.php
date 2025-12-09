<?php
// config/content.php

return [
    'privacy_policy' => [
        'title' => 'Privacy Policy',
        'last_updated' => '2023-11-15',
        'content' => [
            'Introduction' => 'We respect your privacy and are committed to protecting your personal data.',
            'Information We Collect' => [
                'type' => 'list',
                'content' => [
                    'Personal identification information',
                    'Browser and device data',
                    'Usage data'
                ]
            ],
            'How We Use Your Information' => [
                'type' => 'ordered',
                'content' => [
                    'Provide and maintain our service',
                    'Improve user experience',
                    'Communicate with you'
                ]
            ],
            'Data Security' => 'We implement appropriate security measures to protect your personal information.'
        ]
    ]
];

?>