<?php

/*
 * General settings of the website.
 */

return [

    /*
     * Pages, in the order of the menu. The addresses, the menu and the footer
     * are all built from this list.
     *
     * To add a page: 1. add one line here,
     *                2. create resources/views/pages/<name>.blade.php
     */
    'pages' => [
        'home' => ['label' => 'Home', 'url' => '/'],
        'about' => ['label' => 'About', 'url' => '/about'],
        'experience' => ['label' => 'Experience', 'url' => '/experience'],
        'work' => ['label' => 'Work', 'url' => '/work'],
        'interests' => ['label' => 'Interests', 'url' => '/interests'],
        'contact' => ['label' => 'Contact', 'url' => '/contact'],
    ],

    'email' => 'cdemetz27@gmail.com',
    'github' => 'https://github.com/Cdemetz',
    'linkedin' => 'https://www.linkedin.com/in/clement-demetz-852873438',
    'cv' => '/assets/pdf/cv/clement-demetz-cv.pdf',

];
