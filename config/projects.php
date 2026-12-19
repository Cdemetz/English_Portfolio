<?php

/*
 * Projects of the portfolio (Home page cards, Work page tiles and pop-ups).
 *
 * To add a project: copy one block of the list, change its content and put its
 * images in public/assets/img/projects. Best project first.
 */

return [

    /*
     * Categories of the filter on the Work page. A project belongs to a
     * category if it uses at least one of its technologies.
     */
    'categories' => [
        'Web development' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'SSH'],
        'Software development' => ['C# / .NET', 'WPF'],
        'Data & databases' => ['SQL', 'PostgreSQL', 'Power BI', 'GDPR'],
        'System design' => ['UML', 'Merise', 'PowerAMC', 'Visual Paradigm'],
        'UI / UX design' => ['Figma'],
        'Project management' => ['MS Project', 'Azure DevOps'],
    ],

    /*
     * id: used in the address of the pop-up (/work#project-1), never change it.
     * cover: light image (800px wide) for the cards and tiles.
     * images: full-size images, shown in the pop-up carousel.
     * links: buttons at the bottom of the pop-up (the first one is the main button).
     */
    'list' => [
        [
            'id' => 1,
            'cover' => 'sae301-client-website-card.webp',
            'images' => [
                [
                    'src' => 'sae301-client-website.webp',
                    'alt' => 'Home page of the client\'s current online store',
                    'caption' => 'The client\'s current website: the starting point of our redesign.',
                ],
            ],
            'date' => 'Oct 2026 – Feb 2027',
            'time' => '5 months',
            'title' => 'E-Commerce Website for a Smartphone Retailer',
            'description' => 'A five-month team project to design, develop and deploy a complete e-commerce website, from UML modeling to GDPR compliance.',
            'technologies' => [
                'UML',
                'SQL',
                'PostgreSQL',
                'PowerAMC',
                'Laravel',
                'HTML',
                'CSS',
                'JavaScript',
                'C# / .NET',
                'WPF',
                'Power BI',
                'SSH',
                'GDPR',
                'Azure DevOps',
            ],
            'type' => 'University project – SAÉ 3.01',
            'group' => 'Team of 5',
            'context' => 'SAÉ 3.01 is the largest project of the second year of my degree. In a team of five, we are rebuilding the e-commerce website of a smartphone retailer from scratch, showcasing a selection of its computers, smartphones and accessories, in conditions close to a real professional project. It brings together every subject of the course: development, databases, networks, law and communication.',
            'objectives' => 'Rebuild the online store for new and refurbished computers and smartphones and their accessories: a product configurator with compatibility rules between options, the cart and checkout, the customer account, device trade-in and financing. To get there: model the system with UML, build a GDPR-compliant PostgreSQL database, develop the website with Laravel and deploy it on a server, integrate a chatbot and external APIs, secure passwords following the recommendations of the French cybersecurity agency (ANSSI), and write all the legal and user documentation.',
            'my_role' => 'Co-project manager, alongside a teammate. I assign roles and tasks, set deadlines and track the progress of new features.',
            'tasks' => [
                'Designed the UML diagrams and the conceptual data model (MCD)',
                'Wrote the privacy policy and the record of processing activities (GDPR)',
                'Assigned roles and tasks, and followed up with each team member',
            ],
            'key_features' => [
                'Product catalog of computers, smartphones and accessories',
                'Record of processing activities and data protection policy',
                'Cookie and user consent management',
                'Chatbot integrated into the website',
                'More features to come: the project is still in progress',
            ],
            'organization' => 'Scrum approach with one-week development sprints, planned and tracked in Azure DevOps and led by two co-project managers. Each sprint ends with a review with the client, sometimes held in English.',
            'challenge' => 'Sharing roles and tasks fairly within a team of five and meeting every deadline. The design phase was also complex, as GDPR and legal requirements had to be considered before any development could start.',
            'learned' => 'How to combine many technologies and tools in a complex, real-world project. I also learned that communication is essential to a team\'s success, and that listening to others helps me understand their difficulties and needs.',
            'result' => 'In progress – delivery planned for February 2027.',
            'links' => [],
        ],
        [
            'id' => 2,
            'cover' => 'sae201-product-catalog-card.webp',
            'images' => [
                [
                    'src' => 'sae201-product-catalog.webp',
                    'alt' => 'Product catalog screen of the sales application, with edit and delete buttons on each product',
                    'caption' => 'Product catalog, manager view: every product can be edited or deleted.',
                ],
                [
                    'src' => 'sae201-class-diagram.webp',
                    'alt' => 'UML class diagram of the sales application',
                    'caption' => 'Class diagram: one class per business object, all sharing a generic ICrud<T> interface.',
                ],
            ],
            'date' => 'April – May 2026',
            'time' => '2 months',
            'title' => 'Sales Tablet Application',
            'description' => 'A WPF tablet application that lets sales staff create quotes, manage customers and browse the product catalog.',
            'technologies' => ['C# / .NET', 'WPF', 'PostgreSQL', 'Figma'],
            'type' => 'University project – SAÉ 2.01',
            'group' => 'Team of 3',
            'context' => 'As part of the redesign of a furniture company\'s information system, our team developed the sales and administration module of the new solution. The application was designed for tablets and connected to a database designed beforehand.',
            'objectives' => 'Develop a desktop application in WPF and work with datasets to query the company\'s PostgreSQL database.',
            'my_role' => 'Informal team leader. Tasks were shared equally and each member worked autonomously; I was in charge of the entire user interface.',
            'tasks' => [
                'Designed the mockup of the application in Figma',
                'Developed the entire user interface in WPF',
                'Integrated the database data into the application',
            ],
            'key_features' => [
                'Secure login with two roles: sales representative and manager',
                'Quote creation and list of quotes',
                'Customer creation and list of customers',
                'Product catalog with a shopping cart',
                'Data grids with filters by date and customer name',
                'Admin panel to add, edit or delete product categories, quote statuses and customers',
                'Quotes and contracts generated as PDF files',
                'Object-oriented architecture: a generic ICrud<T> interface (create, read, update, delete) shared by every business class',
            ],
            'organization' => 'Collaborative team work with a fixed deadline and tasks shared equally.',
            'challenge' => 'Connecting the PostgreSQL database to the WPF project and displaying the data correctly in the interface.',
            'learned' => 'How to connect a database to an application, and why designing a mockup first makes development much easier.',
            'result' => 'Completed.',
            'links' => [
                [
                    'label' => 'Figma prototype',
                    'url' => 'https://www.figma.com/design/dQeNbHXME8EoEmnjIhlRFs/Sans-titre?node-id=3-36',
                ],
                [
                    'label' => 'Class diagram (PDF)',
                    'url' => '/assets/pdf/projects/sae201-class-diagram.pdf',
                ],
            ],
        ],
        [
            'id' => 3,
            'cover' => 'sae204-dashboard-performance-card.webp',
            'images' => [
                [
                    'src' => 'sae204-dashboard-performance.webp',
                    'alt' => 'Power BI dashboard page with the number of orders, new customers per month and orders by status',
                    'caption' => 'Company performance: orders, new customers and order status, filtered by year.',
                ],
                [
                    'src' => 'sae204-dashboard-analytics.webp',
                    'alt' => 'Power BI dashboard page with the revenue per year and the order lines per category',
                    'caption' => 'Analytics: revenue per year, average prices and order lines per product category.',
                ],
                [
                    'src' => 'sae204-dashboard-geography.webp',
                    'alt' => 'Power BI dashboard page with the revenue and the number of customers per town',
                    'caption' => 'Geography: revenue and registered customers per town and postcode.',
                ],
            ],
            'date' => 'April – May 2026',
            'time' => '2 months',
            'title' => 'Database Design & Power BI Dashboard',
            'description' => 'A new customer and order database for a furniture company, analyzed through an interactive Power BI dashboard.',
            'technologies' => ['SQL', 'PostgreSQL', 'Merise', 'PowerAMC', 'Power BI'],
            'type' => 'University project – SAÉ 2.04',
            'group' => 'Team of 3',
            'context' => 'For the same furniture company as in SAÉ 2.05, our team designed the new database for customers and orders, then turned its data into a dashboard to support business decisions.',
            'objectives' => 'Design the data model, write the SQL script, fill the database with consistent and compliant data, then explore and present the results in a dashboard.',
            'my_role' => 'Team member in a group of three, with tasks shared equally.',
            'tasks' => [
                'Designed the conceptual data model (MCD)',
                'Wrote the SQL script: tables, constraints, checks, inserts and updates',
                'Generated a large, realistic dataset with GenerateData',
                'Analyzed the data and built the Power BI dashboard',
            ],
            'key_features' => [
                'Relational database for customers and orders',
                'Data integrity rules (constraints and checks)',
                'Three-page dashboard: company performance, analytics and geography, with a filter by year',
                'Oral presentation of the dashboard, entirely in English',
            ],
            'organization' => 'Collaborative team work with a fixed deadline, without a specific method.',
            'challenge' => 'Generating a large volume of data that remained consistent with all the constraints of the SQL script.',
            'learned' => 'How to create and administer a database, and how data can support a company\'s analysis and decisions.',
            'result' => 'Our teacher now uses our Power BI presentation as an example for other students.',
            'links' => [],
        ],
        [
            'id' => 4,
            'cover' => 'portfolio-home-card.webp',
            'images' => [
                [
                    'src' => 'portfolio-home.webp',
                    'alt' => 'Home page of this portfolio website',
                    'caption' => 'The home page of this website, with a design coded by hand.',
                ],
                [
                    'src' => 'portfolio-work.webp',
                    'alt' => 'Work page of this portfolio, with the projects orbiting around the technology filter',
                    'caption' => 'The Work page: the projects orbit around the chosen technology.',
                ],
            ],
            'date' => 'November 2026',
            'time' => '1 month',
            'title' => 'Personal Portfolio Website',
            'description' => 'This website: a portfolio with hand-coded CSS and vanilla JavaScript, now running on Laravel, built to present my work to international recruiters.',
            'technologies' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'Figma'],
            'type' => 'University project – English module',
            'group' => 'Solo project',
            'context' => 'Created for my professional English module, this portfolio presents my projects, skills and experience to recruiters abroad. The goal is to stand out and make them want to work with me.',
            'objectives' => 'Learn how to code a website from scratch, with HTML, CSS and JavaScript only, then move it to Laravel to make new pages and projects easier to add.',
            'my_role' => 'Sole designer and developer.',
            'tasks' => [
                'Researched design trends and created mockups and prototypes in Figma',
                'Wrote the HTML structure and developed the design in CSS',
                'Added JavaScript features to automate repetitive tasks',
                'Bought a domain name and optimized the website for search engines (SEO)',
            ],
            'key_features' => [
                'Project cards and pages generated by Laravel from a single list of projects',
                'Technology filter: the matching projects orbit around the chosen category',
                'Pop-up window with the details of each project and an image carousel',
                'Contact form',
            ],
            'organization' => 'Weekly Scrum sprints tracked on a Miro board, with the code versioned on GitHub.',
            'challenge' => 'Finding design inspiration and building a clear, concise structure for visitors. I solved it with a research phase on Awwwards, Pinterest and other web design sites, followed by mockups in Figma.',
            'learned' => 'Many CSS and JavaScript techniques, and how to make my portfolio stand out from other students\' work.',
            'result' => 'Online at clement-demetz.com.',
            'links' => [
                [
                    'label' => 'Live website',
                    'url' => 'https://clement-demetz.com',
                ],
                [
                    'label' => 'GitHub repository',
                    'url' => 'https://github.com/Cdemetz/English_Portfolio',
                ],
            ],
        ],
        [
            'id' => 5,
            'cover' => 'sae205-mockup-catalog-card.webp',
            'images' => [
                [
                    'src' => 'sae205-mockup-catalog.webp',
                    'alt' => 'Figma mockup of the tablet application: product search with filters by range and color',
                    'caption' => 'Figma mockup: product search for franchisees, with filters by range and color.',
                ],
                [
                    'src' => 'sae205-mockup-new-customer.webp',
                    'alt' => 'Figma mockup of the tablet application: form to create a new customer',
                    'caption' => 'Figma mockup: creating a customer record before a new order.',
                ],
                [
                    'src' => 'sae205-activity-diagram.webp',
                    'alt' => 'UML activity diagram of the order process, from the franchisee to the factories',
                    'caption' => 'UML activity diagram: an order\'s journey from the store to the factories and back.',
                ],
                [
                    'src' => 'sae205-use-case-diagram.webp',
                    'alt' => 'UML use case diagram of the factory management part',
                    'caption' => 'UML use case diagram of the factory management part.',
                ],
                [
                    'src' => 'sae205-deployment-diagram.webp',
                    'alt' => 'UML deployment diagram of the company\'s current IT infrastructure',
                    'caption' => 'UML deployment diagram of the current IT infrastructure, analyzed to find its limits.',
                ],
            ],
            'date' => 'April – May 2026',
            'time' => '2 months',
            'title' => 'Project Management & Requirements Analysis',
            'description' => 'Analysis of a furniture company\'s needs, leading to a requirements specification and a complete project management plan.',
            'technologies' => ['UML', 'Visual Paradigm', 'MS Project', 'Figma'],
            'type' => 'University project – SAÉ 2.05',
            'group' => 'Team of 3',
            'context' => 'Our team studied how a furniture company with about 300 franchised stores and several factories currently works: its structure, its activity, and the roles of the project owner (MOA) and the project contractor (MOE). The aim was to prepare a new version of its information system.',
            'objectives' => 'Understand the existing system, identify the expected improvements, and propose the changes required for a new version of the company\'s information system.',
            'my_role' => 'Team leader. I assigned roles and goals, adapted each person\'s tasks to their strengths, and made sure we met every deadline.',
            'tasks' => [
                'Built the project schedule in MS Project',
                'Designed a Figma mockup of the company\'s new solution',
                'Modeled the organization with UML activity, use case and deployment diagrams',
            ],
            'key_features' => [
                'Requirements specification',
                'Analysis of the current IT system and its limits',
                'Use case descriptions with sequence diagrams',
                'Non-functional requirements and proposed solution (Laravel and PostgreSQL)',
                'Project management file',
                'Project schedule in MS Project',
                'UML diagrams and Figma mockup',
            ],
            'organization' => 'Autonomous team work with a fixed deadline; I naturally took the lead to guide the project.',
            'challenge' => 'Defining the company\'s new needs and the changes required to meet them.',
            'learned' => 'How to lead a project from the analysis phase: understanding a client\'s needs, planning the work and organizing a team.',
            'result' => 'Completed.',
            'links' => [
                [
                    'label' => 'Figma mockup',
                    'url' => 'https://www.figma.com/design/Smz3RSJhZGaudyz9FvI1Be/Sans-titre?node-id=0-1&t=BrLQy0Te1uNKiJDW-1',
                ],
                [
                    'label' => 'Requirements specification (PDF, in French)',
                    'url' => '/assets/pdf/projects/sae205-requirements-specification.pdf',
                ],
            ],
        ],
    ],

];
