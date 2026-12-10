<?php
/**
 * Meridian - theme settings
 *
 * Everything the demo shows lives here. SimplePress can override the brand,
 * the colours, the hero and the contact details without touching this file.
 *
 * @package Meridian
 */

return [

    /* ------------------------------------------------------------- colour */
    'theme' => [
        'mode'   => 'light',   // light or dark
        'radius' => 14,
    ],

    'color_mode' => 'auto',    // auto, light or dark
    'nav_style'  => 'classic', // classic, centered, split, pill
    'container'  => 'default', // default, wide, narrow

    'palette' => [
        'light' => [
            'bg'         => '#ffffff',
            'surface'    => '#f4f6fa',
            'ink'        => '#0f172a',
            'muted'      => '#5a6478',
            'accent'     => '#2563eb',
            'accent_ink' => '#ffffff',
            'line'       => '#e2e7ef',
        ],
        'dark' => [
            'bg'         => '#0b1220',
            'surface'    => '#111a2c',
            'ink'        => '#eef2f8',
            'muted'      => '#98a4b8',
            'accent'     => '#6ea8fe',
            'accent_ink' => '#0b1220',
            'line'       => '#22303f',
        ],
    ],

    /* -------------------------------------------------------------- brand */
    'brand' => [
        'name'    => 'Meridian',
        'tagline' => 'Strategy, design and engineering',
        'mark'    => 'M',
    ],

    'nav_cta' => [
        'label'   => 'Book a call',
        'url'     => '',
        'enabled' => true,
    ],

    'contact' => [
        'email'   => 'hello@meridian.studio',
        'phone'   => '+48 22 000 00 00',
        'address' => 'Próżna 9, Warsaw',
        'hours'   => 'Mon to Fri, 9:00 to 18:00',
        'map'     => 'https://www.openstreetmap.org/export/embed.html?bbox=21.00%2C52.23%2C21.02%2C52.24&layer=mapnik',
    ],

    'social' => [
        ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/'],
        ['label' => 'Dribbble', 'url' => 'https://dribbble.com/'],
        ['label' => 'GitHub',   'url' => 'https://github.com/'],
    ],

    'footer_note' => 'A small studio for companies that prefer clear work over loud decks. Demo content, placeholder photos.',

    /* ------------------------------------------------------------ strings */
    'strings' => [
        'skip'        => 'Skip to content',
        'menu'        => 'Menu',
        'close'       => 'Close',
        'light'       => 'Switch colour mode',
        'theme_by'    => 'Meridian theme for GetSimple CMS CE',
        'photos_by'   => 'Demo photos from Pexels',
        'back_to_top' => 'Back to top',
        'next_step'   => 'Next step',
        'page_cta'    => 'Tell us what you are planning and we will answer within one working day.',
        'contact'     => 'Book a call',
        'read_more'   => 'Read more',
        'all_work'    => 'All work',
        'home'        => 'Home',
        'email_label' => 'Email',
        'call_label'  => 'Phone',
    ],

    /* ----------------------------------------------------------- sections */
    /*
     * The default list feeds home.php. The three homes below are separate
     * layouts used by home-agency.php, home-consulting.php and home-product.php.
     */
    'sections' => [
        [
            'type'  => 'hero',
            'layout'=> 'split',
            'eyebrow' => 'Independent studio, Warsaw',
            'title' => "Clear strategy.\nQuiet design.\nSoftware that ships.",
            'lead'  => 'We help mid-sized companies turn a messy idea into a product people can use. Research, brand, interface and code from one small team.',
            'image' => 'images/hero-office.jpg',
            'image_alt' => 'The Meridian studio during a working session',
            'badge' => ['label' => 'Available for Q1 2027', 'text' => 'Two project slots'],
            'buttons' => [
                ['label' => 'Book an intro call', 'url' => '', 'style' => 'primary'],
                ['label' => 'See selected work', 'url' => '#work', 'style' => 'ghost'],
            ],
            'metrics' => [
                ['value' => '48', 'label' => 'products shipped'],
                ['value' => '11', 'label' => 'years in business'],
                ['value' => '9', 'label' => 'people, no subcontractors'],
            ],
        ],
        [
            'type'  => 'logos',
            'title' => 'Trusted by teams at',
            'items' => ['Northwind', 'Kadr', 'Polka', 'Studio Vega', 'Hale', 'Motive'],
        ],
        [
            'type'  => 'services',
            'eyebrow' => 'What we do',
            'title' => 'Four things, done properly.',
            'lead'  => 'No long menu of services. We take on the work we can finish ourselves, and say no to the rest.',
            'items' => [
                ['icon' => 'target', 'title' => 'Product strategy', 'text' => 'Interviews, market checks and a plan short enough to remember. We start with the problem, not the homepage.'],
                ['icon' => 'layers', 'title' => 'Brand and interface', 'text' => 'A visual system that survives contact with real content: type, colour, components and a simple design file.'],
                ['icon' => 'chart',  'title' => 'Web and product design', 'text' => 'Flows, wireframes and polished screens for sites and apps, tested with people before the build starts.'],
                ['icon' => 'shield', 'title' => 'Engineering', 'text' => 'Front-end and back-end work in PHP, JavaScript and whatever the project honestly needs. No framework tax.'],
            ],
        ],
        [
            'type'  => 'cases',
            'eyebrow' => 'Selected work',
            'title' => 'Three projects, three different problems.',
            'lead'  => 'Each case started with a question we could not answer on day one.',
            'items' => [
                [
                    'title' => 'Northwind',
                    'tag'   => 'Logistics platform',
                    'text'  => 'A dispatch tool for 300 drivers, rebuilt around one screen instead of nine. Support tickets dropped by half in the first quarter.',
                    'image' => 'images/case-northwind.jpg',
                    'url'   => '',
                    'result'=> '-52% support tickets',
                ],
                [
                    'title' => 'Kadr',
                    'tag'   => 'Brand and website',
                    'text'  => 'An architecture office with beautiful buildings and an invisible website. New identity, new portfolio, enquiries up.',
                    'image' => 'images/case-kadr.jpg',
                    'url'   => '',
                    'result'=> '3x more enquiries',
                ],
                [
                    'title' => 'Polka',
                    'tag'   => 'E-commerce',
                    'text'  => 'A family bakery moving online without losing the handwriting on the bags. Checkout in two steps, photos of real bread.',
                    'image' => 'images/case-polka.jpg',
                    'url'   => '',
                    'result'=> '+38% online orders',
                ],
            ],
        ],
        [
            'type'  => 'stats',
            'title' => 'A studio measured by what it finishes.',
            'items' => [
                ['value' => '48',  'label' => 'products and sites shipped'],
                ['value' => '11',  'label' => 'years working together'],
                ['value' => '92%', 'label' => 'clients return for a second project'],
                ['value' => '0',   'label' => 'projects outsourced'],
            ],
        ],
        [
            'type'  => 'process',
            'eyebrow' => 'How we work',
            'title' => 'Four steps, no mystery.',
            'lead'  => 'You always know what happens next, who does it and when it lands.',
            'items' => [
                ['title' => 'Intro call', 'text' => 'Thirty minutes, no deck. We ask what the project has to achieve and whether we are the right team for it.'],
                ['title' => 'Scope and quote', 'text' => 'A short written plan with phases, dates and a fixed price. You approve it before anyone opens a design file.'],
                ['title' => 'Design and build', 'text' => 'Weekly demos on a live link. You see the real thing, comment in place, and nothing is hidden until the end.'],
                ['title' => 'Launch and care', 'text' => 'We ship, watch the numbers, fix what shows up in the first month. After that, an optional monthly retainer.'],
            ],
        ],
        [
            'type'  => 'pricing',
            'eyebrow' => 'Engagements',
            'title' => 'Three ways to start.',
            'lead'  => 'Fixed prices, written down. The scope is agreed before the invoice.',
            'plans' => [
                [
                    'name' => 'Sprint',
                    'price' => '12 000 PLN',
                    'period' => 'two weeks',
                    'text' => 'A focused start: research, a concept and a clickable prototype.',
                    'features' => ['Discovery workshop', 'One concept direction', 'Clickable prototype', 'Written summary'],
                    'cta' => 'Start a sprint',
                ],
                [
                    'name' => 'Project',
                    'price' => 'from 45 000 PLN',
                    'period' => 'six to ten weeks',
                    'text' => 'A complete site or product, designed and built by the same team.',
                    'features' => ['Strategy and content plan', 'Design system', 'Build and launch', 'Thirty days of care'],
                    'featured' => true,
                    'cta' => 'Plan a project',
                ],
                [
                    'name' => 'Partner',
                    'price' => '9 500 PLN',
                    'period' => 'per month',
                    'text' => 'An ongoing product team for companies that ship every week.',
                    'features' => ['Reserved design time', 'Development days', 'Monthly review', 'Cancel anytime'],
                    'cta' => 'Talk about a retainer',
                ],
            ],
        ],
        [
            'type'  => 'quotes',
            'eyebrow' => 'Clients',
            'title' => 'What working with us sounds like.',
            'items' => [
                ['quote' => 'They asked better questions than our own product team, then shipped in eight weeks what we had been discussing for a year.', 'name' => 'Anna Nowak', 'role' => 'COO, Northwind'],
                ['quote' => 'The new site looks like the buildings, finally. Enquiries come in from people who already understand what we do.', 'name' => 'Piotr Zieliński', 'role' => 'Partner, Kadr'],
                ['quote' => 'One small team, no account managers, no surprises on the invoice. That is rarer than it should be.', 'name' => 'Marta Wiśniewska', 'role' => 'Founder, Polka'],
            ],
        ],
        [
            'type'  => 'faq',
            'eyebrow' => 'Questions',
            'title' => 'The things people ask before we start.',
            'items' => [
                ['q' => 'How quickly can you start?', 'a' => 'Usually within two to three weeks. We keep two project slots open at a time, so the team you meet is the team that does the work.'],
                ['q' => 'Do you work with our existing developers?', 'a' => 'Often. We can hand over a design system and a specification, or stay on to build it ourselves. Both are normal.'],
                ['q' => 'What does the price include?', 'a' => 'Strategy, design, build and the first month of fixes. Hosting, paid plugins and stock photos are billed at cost.'],
                ['q' => 'Can we stop at the prototype?', 'a' => 'Yes. Some clients take the strategy and prototype to an internal team. The files and the reasoning are yours either way.'],
            ],
        ],
        [
            'type'  => 'team',
            'eyebrow' => 'The team',
            'title' => 'Nine people, one room.',
            'lead'  => 'No subcontractors and no account layer. You talk to the people who make the thing.',
            'items' => [
                ['name' => 'Mara Lange', 'role' => 'Strategy', 'image' => 'images/team-1.jpg'],
                ['name' => 'Jan Kowalski', 'role' => 'Design lead', 'image' => 'images/team-2.jpg'],
                ['name' => 'Ewa Delivery', 'role' => 'Engineering', 'image' => 'images/team-3.jpg'],
                ['name' => 'Tomasz Nowak', 'role' => 'Front-end', 'image' => 'images/team-4.jpg'],
            ],
        ],
        [
            'type'  => 'cta',
            'eyebrow' => 'Next step',
            'title' => 'Tell us what you are planning.',
            'text'  => 'A short call, an honest answer, and a written next step within one working day.',
            'label' => 'Book an intro call',
            'url'   => '',
            'image' => 'images/cta-room.jpg',
        ],
    ],

    /* ---------------------------------------------------------- home pages */
    'homes' => [
        'agency' => [
            [
                'type' => 'hero',
                'layout' => 'split',
                'eyebrow' => 'Independent studio, Warsaw',
                'title' => "Clear strategy.\nQuiet design.\nSoftware that ships.",
                'lead' => 'We help mid-sized companies turn a messy idea into a product people can use. Research, brand, interface and code from one small team.',
                'image' => 'images/hero-office.jpg',
                'image_alt' => 'The Meridian studio during a working session',
                'badge' => ['label' => 'Available for Q1 2027', 'text' => 'Two project slots'],
                'buttons' => [
                    ['label' => 'Book an intro call', 'url' => '', 'style' => 'primary'],
                    ['label' => 'See selected work', 'url' => '#work', 'style' => 'ghost'],
                ],
                'metrics' => [
                    ['value' => '48', 'label' => 'products shipped'],
                    ['value' => '11', 'label' => 'years in business'],
                    ['value' => '9', 'label' => 'people, no subcontractors'],
                ],
            ],
            ['type' => 'logos', 'title' => 'Trusted by teams at', 'items' => ['Northwind', 'Kadr', 'Polka', 'Studio Vega', 'Hale', 'Motive']],
            [
                'type' => 'services',
                'eyebrow' => 'What we do',
                'title' => 'Four things, done properly.',
                'lead' => 'No long menu of services. We take on the work we can finish ourselves, and say no to the rest.',
                'items' => [
                    ['icon' => 'target', 'title' => 'Product strategy', 'text' => 'Interviews, market checks and a plan short enough to remember. We start with the problem, not the homepage.'],
                    ['icon' => 'layers', 'title' => 'Brand and interface', 'text' => 'A visual system that survives contact with real content: type, colour, components and a simple design file.'],
                    ['icon' => 'chart', 'title' => 'Web and product design', 'text' => 'Flows, wireframes and polished screens for sites and apps, tested with people before the build starts.'],
                    ['icon' => 'shield', 'title' => 'Engineering', 'text' => 'Front-end and back-end work in PHP, JavaScript and whatever the project honestly needs. No framework tax.'],
                ],
            ],
            [
                'type' => 'cases',
                'eyebrow' => 'Selected work',
                'title' => 'Three projects, three different problems.',
                'lead' => 'Each case started with a question we could not answer on day one.',
                'items' => [
                    ['title' => 'Northwind', 'tag' => 'Logistics platform', 'text' => 'A dispatch tool for 300 drivers, rebuilt around one screen instead of nine.', 'image' => 'images/case-northwind.jpg', 'url' => '', 'result' => '-52% support tickets'],
                    ['title' => 'Kadr', 'tag' => 'Brand and website', 'text' => 'An architecture office with beautiful buildings and an invisible website.', 'image' => 'images/case-kadr.jpg', 'url' => '', 'result' => '3x more enquiries'],
                    ['title' => 'Polka', 'tag' => 'E-commerce', 'text' => 'A family bakery moving online without losing the handwriting on the bags.', 'image' => 'images/case-polka.jpg', 'url' => '', 'result' => '+38% online orders'],
                ],
            ],
            [
                'type' => 'stats',
                'title' => 'A studio measured by what it finishes.',
                'items' => [
                    ['value' => '48', 'label' => 'products and sites shipped'],
                    ['value' => '11', 'label' => 'years working together'],
                    ['value' => '92%', 'label' => 'clients return for a second project'],
                    ['value' => '0', 'label' => 'projects outsourced'],
                ],
            ],
            [
                'type' => 'process',
                'eyebrow' => 'How we work',
                'title' => 'Four steps, no mystery.',
                'lead' => 'You always know what happens next, who does it and when it lands.',
                'items' => [
                    ['title' => 'Intro call', 'text' => 'Thirty minutes, no deck. We ask what the project has to achieve and whether we are the right team for it.'],
                    ['title' => 'Scope and quote', 'text' => 'A short written plan with phases, dates and a fixed price. You approve it before anyone opens a design file.'],
                    ['title' => 'Design and build', 'text' => 'Weekly demos on a live link. You see the real thing, comment in place, and nothing is hidden until the end.'],
                    ['title' => 'Launch and care', 'text' => 'We ship, watch the numbers, fix what shows up in the first month. After that, an optional monthly retainer.'],
                ],
            ],
            [
                'type' => 'quotes',
                'eyebrow' => 'Clients',
                'title' => 'What working with us sounds like.',
                'items' => [
                    ['quote' => 'They asked better questions than our own product team, then shipped in eight weeks what we had been discussing for a year.', 'name' => 'Anna Nowak', 'role' => 'COO, Northwind'],
                    ['quote' => 'The new site looks like the buildings, finally. Enquiries come in from people who already understand what we do.', 'name' => 'Piotr Zieliński', 'role' => 'Partner, Kadr'],
                    ['quote' => 'One small team, no account managers, no surprises on the invoice.', 'name' => 'Marta Wiśniewska', 'role' => 'Founder, Polka'],
                ],
            ],
            ['type' => 'cta', 'eyebrow' => 'Next step', 'title' => 'Tell us what you are planning.', 'text' => 'A short call, an honest answer, and a written next step within one working day.', 'label' => 'Book an intro call', 'url' => '', 'image' => 'images/cta-room.jpg'],
        ],

        'consulting' => [
            [
                'type' => 'hero',
                'layout' => 'center',
                'eyebrow' => 'Consulting',
                'title' => "Hard problems,\nplain answers.",
                'lead' => 'Product and technology advice for companies between the first customer and the first hundred. No slide factory, no twelve-month roadmap nobody reads.',
                'buttons' => [
                    ['label' => 'Book a diagnostic', 'url' => '', 'style' => 'primary'],
                    ['label' => 'How we work', 'url' => '#process', 'style' => 'ghost'],
                ],
                'metrics' => [
                    ['value' => '2 weeks', 'label' => 'to a written diagnosis'],
                    ['value' => '1 day', 'label' => 'response time'],
                    ['value' => '3', 'label' => 'projects at a time'],
                ],
            ],
            [
                'type' => 'services',
                'eyebrow' => 'Where we help',
                'title' => 'Three moments when a fresh pair of eyes pays for itself.',
                'items' => [
                    ['icon' => 'search', 'title' => 'The product got complicated', 'text' => 'Too many features, too few users. We map the actual journey and cut what does not earn its place.'],
                    ['icon' => 'users', 'title' => 'The team disagrees', 'text' => 'A neutral read of the options, with costs and risks, so the decision stops moving between meetings.'],
                    ['icon' => 'chart', 'title' => 'The numbers stopped growing', 'text' => 'We look at the funnel, the pricing and the support inbox, then propose the smallest experiment that could move a metric.'],
                ],
            ],
            [
                'type' => 'process',
                'eyebrow' => 'The engagement',
                'title' => 'Diagnose, decide, deliver.',
                'lead' => 'Short, written, and priced before it starts.',
                'items' => [
                    ['title' => 'Diagnostic', 'text' => 'Two weeks of interviews, data and a hands-on look at the product. Ends with a written diagnosis, not a deck.'],
                    ['title' => 'Decision', 'text' => 'A working session with the people who can approve the change. We leave with a plan and a name next to each step.'],
                    ['title' => 'Delivery', 'text' => 'We stay for the first iteration, then hand the plan to your team with the reasoning attached.'],
                ],
            ],
            [
                'type' => 'pricing',
                'eyebrow' => 'Prices',
                'title' => 'No hourly billing.',
                'lead' => 'You know the number before the work starts.',
                'plans' => [
                    ['name' => 'Diagnostic', 'price' => '18 000 PLN', 'period' => 'two weeks', 'text' => 'A written diagnosis of the product, the team and the next three moves.', 'features' => ['Ten interviews', 'Data and funnel review', 'Written report', 'One working session'], 'cta' => 'Book a diagnostic'],
                    ['name' => 'Fractional lead', 'price' => '14 000 PLN', 'period' => 'per month', 'text' => 'A senior product lead in your team, two days a week.', 'features' => ['Weekly planning', 'Design and build reviews', 'Hiring support', 'Monthly review'], 'featured' => true, 'cta' => 'Talk about it'],
                ],
            ],
            [
                'type' => 'quotes',
                'eyebrow' => 'Clients',
                'title' => 'A second opinion, on the record.',
                'items' => [
                    ['quote' => 'We had three roadmaps and no decision. Meridian left us with one page and a date.', 'name' => 'Marek Dąbrowski', 'role' => 'CEO, Hale'],
                    ['quote' => 'The diagnostic paid for itself in the first sprint. We stopped building a feature nobody asked for.', 'name' => 'Agnieszka Lis', 'role' => 'CTO, Motive'],
                ],
            ],
            [
                'type' => 'faq',
                'eyebrow' => 'Questions',
                'title' => 'Before you book.',
                'items' => [
                    ['q' => 'Do you sign NDAs?', 'a' => 'Yes, yours or ours. We can send a short mutual NDA before the first call if that helps.'],
                    ['q' => 'What do you need from us?', 'a' => 'Access to the product and its numbers, and six to eight people for interviews. That is usually enough for a diagnosis.'],
                    ['q' => 'What happens after the diagnostic?', 'a' => 'You get the plan and the files. Some clients continue with us, some bring it in-house. Both are a good outcome.'],
                ],
            ],
            ['type' => 'cta', 'eyebrow' => 'Next step', 'title' => 'Bring us the messy version.', 'text' => 'The earlier you ask, the cheaper the answer. Write two sentences and we will take it from there.', 'label' => 'Book a call', 'url' => ''],
        ],

        'product' => [
            [
                'type' => 'hero',
                'layout' => 'image',
                'eyebrow' => 'Product sprint',
                'title' => "From a folder of ideas\nto a working prototype\nin six weeks.",
                'lead' => 'A fixed-scope sprint for teams that need to show something real to a board, a client or an investor.',
                'image' => 'images/hero-product.jpg',
                'image_alt' => 'A product workshop in the studio',
                'badge' => ['label' => 'Next sprint starts in March', 'text' => 'Two places left'],
                'buttons' => [
                    ['label' => 'Reserve a sprint', 'url' => '', 'style' => 'primary'],
                    ['label' => 'See what is included', 'url' => '#pricing', 'style' => 'ghost'],
                ],
            ],
            [
                'type' => 'stats',
                'title' => 'Six weeks, measured honestly.',
                'items' => [
                    ['value' => '6', 'label' => 'weeks from kickoff to prototype'],
                    ['value' => '2', 'label' => 'rounds of user testing'],
                    ['value' => '1', 'label' => 'working build, not a deck'],
                    ['value' => '30', 'label' => 'days of post-sprint care'],
                ],
            ],
            [
                'type' => 'services',
                'eyebrow' => 'Inside the sprint',
                'title' => 'What you actually get.',
                'items' => [
                    ['icon' => 'target', 'title' => 'A tested direction', 'text' => 'Not three options to argue about. One direction, checked with real users, with the reasons written down.'],
                    ['icon' => 'layers', 'title' => 'A small design system', 'text' => 'Components, type and colour that your team can extend without us.'],
                    ['icon' => 'shield', 'title' => 'A running prototype', 'text' => 'Built with the same stack you will use in production, so nothing has to be thrown away.'],
                    ['icon' => 'book', 'title' => 'A handover pack', 'text' => 'Files, decisions, open questions and a plan for the next quarter.'],
                ],
            ],
            [
                'type' => 'cases',
                'eyebrow' => 'Recent sprints',
                'title' => 'Three prototypes that became products.',
                'items' => [
                    ['title' => 'Hale', 'tag' => 'Booking flow', 'text' => 'A three-step booking flow for a home-care network, tested with twelve patients.', 'image' => 'images/case-hale.jpg', 'url' => '', 'result' => 'First booking in 9 days'],
                    ['title' => 'Motive', 'tag' => 'Dashboard', 'text' => 'A fleet dashboard that a dispatcher can read in one glance, on a cheap tablet.', 'image' => 'images/case-motive.jpg', 'url' => '', 'result' => '40% faster dispatch'],
                    ['title' => 'Kadr', 'tag' => 'Portfolio', 'text' => 'A portfolio that loads in under a second and looks like the buildings it shows.', 'image' => 'images/case-kadr.jpg', 'url' => '', 'result' => '3x more enquiries'],
                ],
            ],
            [
                'type' => 'pricing',
                'eyebrow' => 'The sprint',
                'title' => 'One price, one team, six weeks.',
                'items' => [],
                'plans' => [
                    ['name' => 'Product sprint', 'price' => '38 000 PLN', 'period' => 'six weeks', 'text' => 'Everything needed to take an idea to a tested, clickable build.', 'features' => ['Kickoff workshop', 'One direction', 'Design system', 'Running prototype', 'Two testing rounds', 'Handover pack', '30 days of care'], 'featured' => true, 'cta' => 'Reserve a sprint'],
                ],
            ],
            [
                'type' => 'quotes',
                'eyebrow' => 'Clients',
                'title' => 'Six weeks, then a decision.',
                'items' => [
                    ['quote' => 'We walked into the board meeting with a working build instead of a slide. The budget was approved the same day.', 'name' => 'Katarzyna Mazur', 'role' => 'Head of Product, Hale'],
                    ['quote' => 'The prototype answered questions our research had been circling for months.', 'name' => 'Robert Kaczmarek', 'role' => 'COO, Motive'],
                ],
            ],
            [
                'type' => 'faq',
                'eyebrow' => 'Questions',
                'title' => 'Before you reserve.',
                'items' => [
                    ['q' => 'What if the idea is not ready?', 'a' => 'That is what the kickoff week is for. If we cannot find a direction worth testing, we say so in week one and return the unused part of the fee.'],
                    ['q' => 'Can we change the scope mid-sprint?', 'a' => 'Small changes, yes. A new direction restarts the clock, and we agree that in writing before it happens.'],
                    ['q' => 'Do we own the prototype?', 'a' => 'Completely. Code, files and the reasoning behind them, under your name.'],
                ],
            ],
            ['type' => 'cta', 'eyebrow' => 'Next step', 'title' => 'Reserve the next sprint.', 'text' => 'Tell us the idea in two sentences and we will say whether six weeks is realistic.', 'label' => 'Reserve a sprint', 'url' => ''],
        ],
    ],
];
