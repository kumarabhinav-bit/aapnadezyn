<?php
require_once 'config/db.php';

// Seed Testimonials
$testimonials = [
    [
        'client_name' => 'Rahul Sharma',
        'company' => 'Tech Solutions India',
        'review_text' => 'Aapna Dezyn completely transformed our online presence. Their team delivered a stunning, highly functional website that exceeded all our expectations.',
        'rating' => 5,
        'image_url' => 'assets/images/user-default.png',
        'is_active' => 1
    ],
    [
        'client_name' => 'Priya Patel',
        'company' => 'Creative Hub',
        'review_text' => 'The mobile app they developed for us is flawless. The UI/UX design is incredibly intuitive, and our users absolutely love it. Highly recommended!',
        'rating' => 5,
        'image_url' => 'assets/images/user-default.png',
        'is_active' => 1
    ],
    [
        'client_name' => 'Amit Kumar',
        'company' => 'E-commerce Ventures',
        'review_text' => 'Fantastic service and great communication throughout the project. Our sales have increased significantly since they optimized our platform for SEO.',
        'rating' => 4,
        'image_url' => 'assets/images/user-default.png',
        'is_active' => 1
    ]
];

foreach ($testimonials as $t) {
    $sql = "INSERT INTO testimonials (client_name, company, review_text, rating, image_url, is_active) VALUES ('{$t['client_name']}', '{$t['company']}', '{$t['review_text']}', {$t['rating']}, '{$t['image_url']}', {$t['is_active']})";
    $conn->query($sql);
}
echo "Testimonials seeded. <br>";

// Seed FAQs
$faqs = [
    [
        'question' => 'What services do you offer?',
        'answer' => 'We offer a wide range of digital services including Website Development, Mobile App Development, UI/UX Design, SEO Optimization, and Digital Marketing.',
        'display_order' => 1,
        'is_active' => 1
    ],
    [
        'question' => 'How long does it take to build a website?',
        'answer' => 'The timeline depends on the complexity and requirements of the project. A basic business website usually takes 2-4 weeks, while a complex e-commerce platform may take 6-12 weeks.',
        'display_order' => 2,
        'is_active' => 1
    ],
    [
        'question' => 'Do you provide ongoing support after launch?',
        'answer' => 'Yes, we provide 24/7 technical support and maintenance packages to ensure your website or app remains secure, up-to-date, and running smoothly.',
        'display_order' => 3,
        'is_active' => 1
    ],
    [
        'question' => 'Are your websites mobile-friendly?',
        'answer' => 'Absolutely! All our websites are built with a mobile-first approach, ensuring they look stunning and function perfectly on smartphones, tablets, and desktops.',
        'display_order' => 4,
        'is_active' => 1
    ]
];

foreach ($faqs as $f) {
    $sql = "INSERT INTO faqs (question, answer, display_order, is_active) VALUES ('{$f['question']}', '{$f['answer']}', {$f['display_order']}, {$f['is_active']})";
    $conn->query($sql);
}
echo "FAQs seeded. <br>";

?>
