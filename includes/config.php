<?php
// Global Configuration & Constants
define('SITE_NAME', 'FirePhoenixDev');
define('SITE_TAGLINE', 'We Build Digital Solutions That Move Businesses Forward.');
define('SITE_URL', 'http://localhost/fire');

function get_page_meta($page = 'home') {
    $meta = [
        'home' => [
            'title' => 'FirePhoenixDev — Premium Technology & Digital Solutions',
            'description' => 'FirePhoenixDev designs and develops high-end Websites, Custom Software, AI Automations, Mobile Apps, and WhatsApp API solutions.'
        ],
        'services' => [
            'title' => 'Our Services — FirePhoenixDev',
            'description' => 'Explore FirePhoenixDev services: Web Development, Custom Software Engineering, AI Automations, and Digital Growth.'
        ],
        'products' => [
            'title' => 'Products & Solutions — FirePhoenixDev',
            'description' => 'Discover solutions built by FirePhoenixDev: Apana Broadcast, Digital Visiting Card (DVC), and VeriSync.'
        ],
        'portfolio' => [
            'title' => 'Selected Work & Case Studies — FirePhoenixDev',
            'description' => 'Explore our featured technology, web application, and software engineering client projects.'
        ],
        'about' => [
            'title' => 'About Us — FirePhoenixDev',
            'description' => 'Learn how FirePhoenixDev builds modern, scalable digital infrastructure and AI solutions for businesses.'
        ],
        'contact' => [
            'title' => 'Contact Us — FirePhoenixDev',
            'description' => 'Get in touch with the FirePhoenixDev team to start your project or request a solution demo.'
        ],
        'blog' => [
            'title' => 'Insights & Tech Articles — FirePhoenixDev',
            'description' => 'Articles and industry insights on AI automation, web engineering, software architecture, and digital growth.'
        ]
    ];

    return isset($meta[$page]) ? $meta[$page] : $meta['home'];
}
?>
