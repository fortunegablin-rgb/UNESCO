<?php

/**
 * Master institutional content — Zimbabwe National Commission for UNESCO (ZIMNATCOM).
 *
 * Transcribed from the approved master content document ("WEBSITE CONTENT edited").
 * Editing notes applied during transcription:
 *  - Word-processing artefacts removed, duplicate blocks merged, punctuation repaired.
 *  - No facts, names, dates, figures or contact details have been invented.
 *    Fields that are not yet confirmed by the Secretariat are deliberately null
 *    and are not rendered (see 'contact').
 */

return [

    /* =====================================================================
       Institutional identity
       ===================================================================== */

    'org' => [
        'name' => 'Zimbabwe National Commission for UNESCO',
        'abbreviation' => 'ZIMNATCOM',
        'short_name' => 'ZIMNATCOM for UNESCO',
        'tagline' => 'Connecting Zimbabwe with UNESCO',
        'ministry' => 'Ministry of Higher and Tertiary Education, Innovation, Science and Technology Development',
        'country' => 'Zimbabwe',
        'established' => '3 March 1987',
        'established_by' => 'Presidential Decree',
        'member_state_since' => '1980',
        'vision' => 'To be a leading platform promoting knowledge, innovation, cultural diversity and sustainable development.',
        'mission' => 'To coordinate and monitor the implementation of UNESCO programmes to promote peace, security and sustainable development through education, sciences, culture, social and human sciences, and communication and information.',
        'summary' => 'The Zimbabwe National Commission (ZIMNATCOM) for UNESCO is the national link between the Government of Zimbabwe and the United Nations Educational, Scientific and Cultural Organisation (UNESCO).',
        'blurb' => 'The Zimbabwe National Commission for UNESCO facilitates Zimbabwe\'s engagement with UNESCO across education, sciences, social and human sciences, culture, and communication and information.',
    ],

    // Official UNESCO Regional Office for Southern Africa accounts in UNESCO DataHub.
    'regional_social' => [
        'facebook' => 'https://www.facebook.com/unescoROSA',
        'x' => 'https://twitter.com/unescoROSA',
        'youtube' => 'https://www.youtube.com/channel/UCJN3jAOFbVb-m4gvLrwkc_g',
    ],

    /* =====================================================================
       Contact — only confirmed details are rendered.
       'email' and 'phone' are null until published by the Secretariat.
       ===================================================================== */

    'contact' => [
        'postal_label' => 'Postal Address',
        'postal' => ['P. Bag CY 7732', 'Causeway', 'Harare', 'Zimbabwe'],
        'physical_label' => 'Physical Address',
        'physical' => [
            '5th Floor, Block F',
            'New Government Complex',
            'Corner Samora Machel Avenue and S. Muzenda Street',
            'Harare, Zimbabwe',
        ],
        'email' => null,
        'phone' => null,
        // Official communication platforms. Add ['label' => 'Facebook', 'href' => 'https://…']
        // entries as the Secretariat confirms each channel; none are invented here.
        'social' => [],
        'social_note' => 'Follow ZIMNATCOM through its official communication platforms for news, opportunities, events and updates.',
        'general_note' => 'For general enquiries, UNESCO programme information and stakeholder engagement, please contact the ZIMNATCOM Secretariat through the official contact channels published on this website.',
        'programme_note' => 'For programme-specific enquiries, please select the relevant UNESCO area of competence.',
    ],

    /* =====================================================================
       Notices

       The notice board linked from the home banner. Each entry renders on the
       banner (the newest two) and on /{language}/notices. Entries flagged
       `draft` carry a visible Draft badge — replace these three placeholders
       with official notices and drop the flag before launch. Newest first.
       ===================================================================== */

    'notices' => [
        'heading' => 'Notices',
        'lead' => 'Official announcements, calls and public notices issued by the Zimbabwe National Commission for UNESCO.',
        'empty' => 'There are no notices at present. Please check back soon.',
        'items' => [
            [
                'title' => 'Call for nominations: national candidatures for UNESCO 2026 prizes',
                'date' => '2026-11-20',
                'draft' => true,
                'body' => 'The Secretariat invites nominating institutions to submit national candidatures for the 2026 UNESCO prize cycles. Submissions should reach the Commission through the official contact channels, accompanied by the supporting documentation required for the relevant prize.',
            ],
            [
                'title' => 'Public notice: consultation on the national heritage inventory',
                'date' => '2026-11-12',
                'draft' => true,
                'body' => 'Stakeholders are invited to comment on the draft national inventory update ahead of its submission. Comments should be directed to the Secretariat by the published deadline.',
            ],
            [
                'title' => 'Notice board now live',
                'date' => '2026-11-01',
                'draft' => true,
                'body' => 'The Commission now publishes official notices on this page. Announcements appear here first and are also surfaced on the home page banner.',
            ],
        ],
    ],

    /* =====================================================================
       Home page
       ===================================================================== */

    'home' => [
        'hero' => [
            'banner' => 'Heritage',
            'eyebrow' => 'Zimbabwe National Commission for UNESCO',
            'title' => 'Connecting Zimbabwe with UNESCO',
            'lead' => 'The national link between the Government of Zimbabwe and UNESCO — coordinating programmes across education, sciences, social and human sciences, culture, and communication and information.',
            'supporting' => 'Explore UNESCO\'s work in Zimbabwe and discover how you can get involved.',
        ],
        'intro' => [
            'The Zimbabwe National Commission (ZIMNATCOM) for UNESCO is the national link between the Government of Zimbabwe and the United Nations Educational, Scientific and Cultural Organisation (UNESCO).',
            'The Commission facilitates Zimbabwe\'s engagement with UNESCO and coordinates UNESCO-related programmes, initiatives and activities across education, sciences, social and human sciences, culture, and communication and information.',
            'Through collaboration with Government institutions, universities and other educational institutions, research organisations, cultural and heritage institutions, media organisations, civil society, communities, development partners and other stakeholders, ZIMNATCOM contributes to the advancement of knowledge, sustainable development, cultural diversity, access to information and international cooperation.',
        ],
        'member_state' => [
            'heading' => 'UNESCO in Zimbabwe',
            'cta' => 'Discover Zimbabwe\'s UNESCO heritage and initiatives',
        ],
        'featured' => [
            'heading' => 'Featured UNESCO Initiatives',
            'items' => [
                [
                    'name' => 'Chimanimani Biosphere Reserve',
                    'kind' => 'Man and the Biosphere Programme',
                    'description' => 'Explore Zimbabwe\'s engagement with the UNESCO Man and the Biosphere Programme and the conservation and sustainable development work taking place in the Chimanimani and the Middle Zambezi landscape.',
                    'route' => ['name' => 'heritage.show', 'params' => ['collection' => 'biosphere-reserves', 'slug' => 'chimanimani-biosphere-reserve']],
                    'image' => 'images/programme-science.jpg',
                ],
                [
                    'name' => 'O3 PLUS',
                    'kind' => 'Our Rights, Our Lives, Our Future PLUS',
                    'description' => 'Discover UNESCO\'s work to promote health, well-being, safe and inclusive environments and life skills among students in higher and tertiary education institutions.',
                    'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'education', 'programme' => 'o3-plus']],
                    'image' => 'images/programme-education.jpg',
                ],
                [
                    'name' => 'TECH SPARK Africa',
                    'kind' => 'Science, Technology and Innovation',
                    'description' => 'Learn about the regional initiative using simulation-based learning and digital technologies to strengthen STEM skills and youth employability in Zimbabwe.',
                    'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'sciences', 'programme' => 'tech-spark-africa']],
                    'image' => 'images/news/science-partnership.jpg',
                ],
            ],
        ],
        'news_intro' => 'Stay informed about:',
        'news_scope' => [
            'ZIMNATCOM activities',
            'UNESCO programmes',
            'Stakeholder engagements',
            'Workshops and conferences',
            'International observances',
            'UNESCO missions',
            'Calls and opportunities',
            'Heritage and conservation initiatives',
            'National and international developments related to UNESCO',
        ],
        'stay_connected' => 'Follow ZIMNATCOM for UNESCO through its official communication platforms for the latest information, announcements and opportunities.',
    ],

    /* =====================================================================
       About
       ===================================================================== */

    'about' => [
        'lead' => 'The Zimbabwe National Commission (ZIMNATCOM) for UNESCO is the national link between the Government of Zimbabwe and UNESCO.',
        'body' => [
            'The Commission facilitates Zimbabwe\'s participation in UNESCO programmes and activities and promotes cooperation between UNESCO and national stakeholders working in education, natural sciences, culture, social and human sciences, and communication and information.',
            'ZIMNATCOM works with Government ministries, departments and agencies, educational institutions, universities, research organisations, cultural institutions, media organisations, civil society, communities, development partners and other stakeholders to advance areas within UNESCO\'s mandate.',
            'The Commission also contributes to the dissemination of UNESCO information, facilitates participation in relevant UNESCO meetings and initiatives, promotes national engagement with UNESCO\'s normative instruments and supports the coordination of UNESCO-related activities in Zimbabwe.',
        ],
        'legal' => [
            'heading' => 'Legal Status and Establishment',
            'body' => [
                'The Zimbabwe National Commission for UNESCO was established by Presidential Decree on 3 March 1987.',
                'The Commission operates as a national coordinating mechanism for UNESCO-related programmes and activities in Zimbabwe and is situated under the Ministry of Higher and Tertiary Education, Innovation, Science and Technology Development.',
            ],
            'facts' => [
                ['label' => 'Established', 'value' => '3 March 1987'],
                ['label' => 'Instrument', 'value' => 'Presidential Decree'],
                ['label' => 'Reporting Ministry', 'value' => 'Ministry of Higher and Tertiary Education, Innovation, Science and Technology Development'],
                ['label' => 'UNESCO Member State since', 'value' => '1980'],
            ],
        ],
        'mandate' => 'ZIMNATCOM\'s mandate is to facilitate Zimbabwe\'s engagement with UNESCO and promote cooperation between UNESCO and national stakeholders in areas falling within UNESCO\'s fields of competence.',
        'functions' => [
            'Advising the Government of Zimbabwe on matters relating to UNESCO and its programmes',
            'Serving as a liaison mechanism between UNESCO and relevant Government ministries, departments, agencies, institutions, civil society organisations and individuals',
            'Facilitating Zimbabwe\'s active participation in the preparation, planning, implementation and evaluation of UNESCO programmes and activities',
            'Facilitating the participation of Zimbabwe in sessions of the UNESCO General Conference and other intergovernmental meetings',
            'Fostering relations with National Commissions for UNESCO in other Member States',
            'Promoting cooperation in joint programmes, projects, studies and activities',
            'Facilitating access to UNESCO information, programmes, opportunities and resources',
            'Supporting national engagement with UNESCO Conventions and normative instruments',
            'Monitoring and communicating Zimbabwe\'s engagement with UNESCO programmes and instruments',
        ],
        'governance' => [
            'lead' => 'ZIMNATCOM works within the national institutional framework established for the coordination of Zimbabwe\'s engagement with UNESCO.',
            'body' => [
                'The Commission works closely with the responsible Government ministries, departments and agencies, national institutions, academic and research organisations, civil society and other stakeholders.',
                'The Commission also works with UNESCO and other National Commissions to facilitate international cooperation and Zimbabwe\'s participation in UNESCO programmes and processes.',
            ],
        ],
        'secretariat' => [
            'heading' => 'The Secretariat',
            'body' => [
                'The ZIMNATCOM Secretariat provides the day-to-day coordination and administrative support required to facilitate the Commission\'s mandate.',
                'The Secretariat works across UNESCO\'s areas of competence and engages with national stakeholders, UNESCO offices, National Commissions, development partners and other institutions.',
            ],
            'areas' => [
                'Education',
                'Sciences',
                'Social and Human Sciences',
                'Culture',
                'Communication and Information',
                'Administration and Finance',
            ],
            'note' => 'The Secretariat is organised across UNESCO\'s areas of competence, with dedicated coordination for each programme area supported by administration and finance functions.',
        ],
        /* Commission leadership — rendered on the Governance page.
           `focus` is the CSS object-position used when the 4:5 crop trims the
           source, so each portrait keeps its subject's head in frame. */
        'leadership' => [
            [
                'role' => 'Chairperson',
                'name' => 'Hon. Dr. Amb. F. Shava',
                'note' => null,
                'photo' => 'images/leadership/chairperson.jpg',
                'focus' => '50% 20%',
            ],
            [
                'role' => 'Vice Chairperson',
                'name' => 'Prof. F. Tagwira',
                'note' => 'Permanent Secretary',
                'photo' => 'images/leadership/vice-chairperson.jpg',
                'focus' => '50% 18%',
            ],
            [
                'role' => 'Secretary-General',
                'name' => 'Ms M. J. Chirapa',
                'note' => null,
                'photo' => 'images/leadership/secretary-general.jpg',
                'focus' => '50% 50%',
            ],
        ],
        'chairperson' => [
            'name' => 'Hon. Dr. Amb. F. Shava',
            'role' => 'Chairperson',
            // Relative to public/. The card falls back to the institutional
            // placeholder panel until this file is present.
            'photo' => 'images/leadership/chairperson.jpg',
        ],
        'secretary_general' => [
            'eyebrow' => 'Message from the Secretary-General',
            'name' => 'Mrs Margaret Julia Chirapa',
            // Relative to public/. The card falls back to the institutional
            // placeholder panel until this file is present.
            'photo' => 'images/leadership/secretary-general.jpg',
            'title' => 'Welcome to the official website of the Zimbabwe National Commission for UNESCO',
            'body' => [
                'The Zimbabwe National Commission for UNESCO plays an important role in connecting Zimbabwe with UNESCO and facilitating cooperation in education, natural sciences, culture, social and human sciences, and communication and information.',
                'UNESCO\'s mandate speaks directly to Zimbabwe\'s development priorities. Education strengthens human capital and creates opportunities. Science, technology and innovation support national development. Culture strengthens identity, heritage and social cohesion. Communication and information promote knowledge, access to information and informed participation in society. Social and human sciences contribute to inclusive and peaceful communities.',
                'Through this website, we seek to make UNESCO\'s work more accessible to the people and institutions of Zimbabwe.',
                'The platform provides information about UNESCO programmes, Zimbabwe\'s UNESCO heritage and initiatives, opportunities for participation, national activities, publications, news and resources.',
                'We encourage Government institutions, educational and research institutions, cultural organisations, media practitioners, civil society, communities, young people, development partners and members of the public to explore the opportunities available through UNESCO and to engage with the Commission.',
                'Together, we can strengthen Zimbabwe\'s contribution to UNESCO and ensure that knowledge, science, culture, education and information contribute meaningfully to peace and sustainable development.',
            ],
            'signature_role' => 'Secretary-General',
            'signature_org' => 'Zimbabwe National Commission for UNESCO',
        ],
    ],

    /* =====================================================================
       Areas of competence — UNESCO programme sectors
       ===================================================================== */

    'sectors' => [

        /* ---------------------------------------------------------------- */
        'education' => [
            'slug' => 'education',
            'name' => 'Education',
            'eyebrow' => 'Area of Competence',
            'card' => 'Promoting inclusive, equitable and quality education, lifelong learning, global citizenship, digital transformation and skills development.',
            'icon' => 'education',
            'image' => 'images/programme-education.jpg',
            'intro' => [
                'Education is at the heart of UNESCO\'s mission and is fundamental to building peaceful, inclusive and sustainable societies.',
                'UNESCO works to advance inclusive and equitable quality education and lifelong learning opportunities while supporting countries to strengthen education systems, develop relevant skills and respond to changing social, technological and economic environments.',
                'In Zimbabwe, engagement with UNESCO\'s Education Sector spans school education, higher and tertiary education, teacher development, global citizenship, education for sustainable development, digital transformation, student well-being and academic cooperation.',
                'ZIMNATCOM facilitates engagement between UNESCO and relevant national education stakeholders and supports access to UNESCO programmes, initiatives, information and opportunities.',
            ],
            'priority_areas' => [
                'Inclusive and equitable quality education',
                'Lifelong learning opportunities',
                'Teacher development',
                'Global citizenship education',
                'Education for sustainable development',
                'Digital transformation in education',
                'Higher and tertiary education',
                'Student well-being and academic cooperation',
            ],
            'programmes' => [

                'aspnet' => [
                    'slug' => 'aspnet',
                    'name' => 'UNESCO Associated Schools Network',
                    'abbr' => 'ASPnet',
                    'kind' => 'Global network of educational institutions',
                    'summary' => 'A global network of educational institutions committed to promoting UNESCO\'s values through education, peace, human rights and global citizenship.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The UNESCO Associated Schools Network (ASPnet) is a global network of educational institutions committed to promoting UNESCO\'s values through education.',
                            'Associated Schools provide learning environments where learners explore issues relating to peace, human rights, sustainable development, intercultural understanding and global citizenship.',
                            'Through participation in the network, schools can connect with educational institutions in other countries and engage in activities that encourage learners to become active contributors to peaceful and sustainable societies.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'lead' => 'ASPnet seeks to:', 'items' => [
                            'Promote UNESCO values and principles',
                            'Encourage education for peace and global citizenship',
                            'Promote intercultural understanding',
                            'Strengthen awareness of sustainable development',
                            'Encourage innovative learning approaches',
                            'Promote international cooperation among schools',
                            'Empower learners to participate in addressing global and local challenges',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean schools and educational institutions can participate in UNESCO Associated Schools activities and initiatives through the national coordination arrangements facilitated by ZIMNATCOM.',
                            'Activities may include school-based projects, awareness campaigns, environmental initiatives, cultural exchanges, peace education and international networking.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Primary schools', 'Secondary schools', 'Teachers', 'Learners', 'Education authorities', 'Relevant educational organisations',
                        ]],
                        ['type' => 'text', 'heading' => 'How to Get Involved', 'body' => [
                            'Schools interested in ASPnet can contact ZIMNATCOM for information on participation, membership and relevant national activities.',
                        ]],
                    ],
                ],

                'education-for-sustainable-development' => [
                    'slug' => 'education-for-sustainable-development',
                    'name' => 'Education for Sustainable Development',
                    'abbr' => 'ESD',
                    'kind' => 'Programme',
                    'summary' => 'Equipping learners with the knowledge, skills, values and attitudes required to contribute to a sustainable future.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Education for Sustainable Development (ESD) equips learners with the knowledge, skills, values and attitudes required to contribute to a sustainable future.',
                            'ESD connects education with issues such as climate change, environmental sustainability, responsible consumption, social inclusion and sustainable livelihoods.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'lead' => 'ESD seeks to:', 'items' => [
                            'Promote sustainability through education',
                            'Strengthen climate and environmental awareness',
                            'Develop critical-thinking and problem-solving skills',
                            'Encourage sustainable lifestyles',
                            'Promote responsible use of natural resources',
                            'Support learners to contribute to sustainable development',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Engagement', 'items' => [
                            'Climate education', 'Environmental education', 'Teacher capacity development',
                            'School sustainability projects', 'Science education', 'Community awareness',
                            'Sustainable development education',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe engages with UNESCO\'s work on Education for Sustainable Development through educational institutions, teacher development, environmental education and related initiatives.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Schools', 'Universities', 'Teachers', 'Learners', 'Researchers',
                            'Environmental organisations', 'Civil society organisations', 'Development partners',
                        ]],
                    ],
                ],

                'global-citizenship-education' => [
                    'slug' => 'global-citizenship-education',
                    'name' => 'Global Citizenship Education',
                    'abbr' => 'GCED',
                    'kind' => 'Programme',
                    'summary' => 'Helping learners develop the knowledge, values, attitudes and skills needed to contribute to peaceful, inclusive and sustainable societies.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Global Citizenship Education (GCED) helps learners develop the knowledge, values, attitudes and skills needed to contribute to peaceful, inclusive and sustainable societies.',
                            'GCED encourages respect for human rights, cultural diversity, dialogue, tolerance and responsible citizenship.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Promote a culture of peace',
                            'Strengthen human rights education',
                            'Encourage intercultural dialogue',
                            'Promote respect for diversity',
                            'Develop responsible citizenship',
                            'Encourage active participation',
                            'Equip young people to respond to local and global challenges',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'GCED provides opportunities for Zimbabwean educational institutions and youth to engage with issues of peace, human rights, intercultural understanding, sustainable development and responsible citizenship.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Schools', 'Universities', 'Teachers', 'Students', 'Youth organisations',
                            'Civil society', 'Community organisations',
                        ]],
                    ],
                ],

                'unesco-chairs-and-unitwin' => [
                    'slug' => 'unesco-chairs-and-unitwin',
                    'name' => 'UNESCO Chairs and UNITWIN',
                    'abbr' => 'UNITWIN',
                    'kind' => 'Academic cooperation network',
                    'summary' => 'Promoting international academic cooperation, networking, knowledge exchange and research collaboration between universities and research institutions.',
                    'facts' => [
                        ['label' => 'Chairs and networks associated with Zimbabwe', 'value' => '3'],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The UNESCO Chairs and UNITWIN Programme promotes international academic cooperation, networking, knowledge exchange and research collaboration.',
                            'The programme brings universities and research institutions together to strengthen expertise and contribute academic knowledge to national, regional and global development priorities.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Promote international academic cooperation',
                            'Strengthen research networks',
                            'Support knowledge exchange',
                            'Encourage interdisciplinary research',
                            'Develop academic capacity',
                            'Strengthen links between universities and wider society',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe participates in the UNESCO Chairs and UNITWIN network. UNESCO currently lists three UNESCO Chairs and UNITWIN Networks associated with Zimbabwe.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Universities', 'Research institutions', 'Academics', 'Researchers',
                            'Postgraduate students', 'Academic networks',
                        ]],
                        ['type' => 'text', 'heading' => 'How to Get Involved', 'body' => [
                            'Universities and academic institutions interested in UNESCO Chairs or UNITWIN cooperation can engage with ZIMNATCOM for information and guidance.',
                        ]],
                    ],
                ],

                'o3-plus' => [
                    'slug' => 'o3-plus',
                    'name' => 'O3 PLUS',
                    'abbr' => 'O3 PLUS',
                    'kind' => 'Our Rights, Our Lives, Our Future PLUS',
                    'summary' => 'Supporting students in higher and tertiary education to make informed decisions about health and well-being, and to learn in safe, inclusive environments.',
                    'featured' => true,
                    'facts' => [
                        ['label' => 'Phase II period', 'value' => '2026 – 2029'],
                        ['label' => 'Institutions covered', 'value' => '52 higher and tertiary education institutions'],
                        ['label' => 'Implementing partner', 'value' => 'Ministry of Higher and Tertiary Education, Innovation, Science and Technology Development'],
                        ['label' => 'Funding partner', 'value' => 'Swiss Agency for Development and Cooperation'],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'O3 PLUS is a UNESCO programme supporting students in higher and tertiary education systems to make informed decisions about their health and well-being and to learn and study in safe and inclusive environments.',
                            'In Zimbabwe, Phase II of O3 PLUS runs from 2026 to 2029 and covers 52 higher and tertiary education institutions. The programme is implemented with the Ministry of Higher and Tertiary Education, Innovation, Science and Technology Development and funded by the Swiss Agency for Development and Cooperation.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'lead' => 'The programme seeks to:', 'items' => [
                            'Promote informed choices about health and well-being',
                            'Strengthen health-promoting campuses',
                            'Strengthen health systems within higher and tertiary education institutions',
                            'Promote safe and inclusive campus environments',
                            'Address gender-based violence',
                            'Strengthen evidence-based approaches',
                            'Promote access to relevant information and services',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'O3 PLUS Phase II is currently being implemented across 52 higher and tertiary education institutions in Zimbabwe.',
                            'The programme works with institutions and stakeholders to strengthen student well-being, health education, inclusive campus environments and institutional capacity.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Universities', 'Polytechnics', 'Teachers\' colleges',
                            'Other higher and tertiary education institutions', 'Students',
                            'Academic and support staff', 'Relevant service providers and partners',
                        ]],
                    ],
                ],

                'digital-transformation-in-education' => [
                    'slug' => 'digital-transformation-in-education',
                    'name' => 'Digital Transformation in Education',
                    'kind' => 'Programme',
                    'summary' => 'Promoting the responsible and inclusive use of technology to strengthen teaching, learning and access to educational resources.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Digital technologies are transforming how education is delivered, accessed and managed.',
                            'UNESCO promotes the responsible and inclusive use of technology to strengthen teaching and learning, improve access to educational resources, support teachers and equip learners with digital competencies.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Digital learning', 'Artificial Intelligence in education', 'Teacher digital competencies',
                            'Open Educational Resources', 'Online and distance learning', 'Digital literacy',
                            'Educational technology', 'Digital inclusion',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe engages with UNESCO initiatives that support digital transformation in education and the development of digital skills among teachers, learners and institutions.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Educational institutions', 'Teachers', 'Students', 'Researchers',
                            'Policymakers', 'Technology organisations', 'Development partners',
                        ]],
                    ],
                ],

                'higher-education-and-lifelong-learning' => [
                    'slug' => 'higher-education-and-lifelong-learning',
                    'name' => 'Higher Education and Lifelong Learning',
                    'kind' => 'Programme',
                    'summary' => 'Promoting higher education systems that are inclusive, innovative, quality-driven and responsive to national and global needs.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'UNESCO promotes higher education systems that are inclusive, innovative, quality-driven and responsive to changing national and global needs.',
                            'The work includes access to higher education, quality assurance, academic cooperation, recognition of qualifications, lifelong learning and skills development.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Quality higher education', 'Recognition of qualifications', 'Academic mobility',
                            'International cooperation', 'Lifelong learning', 'Skills development',
                            'Higher education policy', 'Innovation and research',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'ZIMNATCOM facilitates engagement with UNESCO initiatives relevant to higher and tertiary education and supports communication of relevant opportunities and programmes to national institutions.',
                        ]],
                    ],
                ],
            ],
        ],

        /* ---------------------------------------------------------------- */
        'sciences' => [
            'slug' => 'sciences',
            'name' => 'Sciences',
            'eyebrow' => 'Area of Competence',
            'card' => 'Promoting scientific knowledge, biodiversity conservation, water security, science, technology and innovation, and sustainable development.',
            'icon' => 'sciences',
            'image' => 'images/programme-science.jpg',
            'intro' => [
                'UNESCO promotes science, technology and innovation as important foundations for sustainable development.',
                'The Sciences Sector supports scientific research, environmental sustainability, biodiversity conservation, water management, innovation, STEM education, open science and ethical approaches to scientific and technological development.',
                'In Zimbabwe, UNESCO-related science activities include work under the Man and the Biosphere Programme, water and hydrological initiatives, science and innovation, STEM development and emerging areas of science and technology.',
            ],
            'priority_areas' => [
                'Biodiversity conservation',
                'Biosphere reserves and the Man and the Biosphere Programme',
                'Water security and hydrological science',
                'Science, technology and innovation',
                'STEM education and skills',
                'Open science and research collaboration',
                'Climate resilience and environmental monitoring',
                'Science–policy linkages',
            ],
            'programmes' => [

                'man-and-the-biosphere' => [
                    'slug' => 'man-and-the-biosphere',
                    'name' => 'Man and the Biosphere Programme',
                    'abbr' => 'MAB',
                    'kind' => 'Intergovernmental scientific programme',
                    'summary' => 'Promoting biodiversity conservation alongside sustainable social and economic development through Zimbabwe\'s two biosphere reserves.',
                    'facts' => [
                        ['label' => 'Biosphere reserves in Zimbabwe', 'value' => '2 — Middle Zambezi and Chimanimani'],
                    ],
                    'related' => [
                        ['label' => 'Middle Zambezi Biosphere Reserve', 'route' => ['name' => 'heritage.show', 'params' => ['collection' => 'biosphere-reserves', 'slug' => 'middle-zambezi-biosphere-reserve']]],
                        ['label' => 'Chimanimani Biosphere Reserve', 'route' => ['name' => 'heritage.show', 'params' => ['collection' => 'biosphere-reserves', 'slug' => 'chimanimani-biosphere-reserve']]],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'UNESCO\'s Man and the Biosphere (MAB) Programme promotes the conservation of biodiversity while supporting sustainable social and economic development.',
                            'Biosphere reserves are places where conservation, research, education and sustainable livelihoods can be advanced together.',
                            'Zimbabwe currently has two biosphere reserves: Middle Zambezi and Chimanimani.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'lead' => 'The MAB Programme seeks to:', 'items' => [
                            'Conserve biodiversity',
                            'Promote sustainable development',
                            'Support research and monitoring',
                            'Strengthen environmental education',
                            'Promote sustainable livelihoods',
                            'Encourage community participation',
                            'Strengthen cooperation among stakeholders',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe\'s engagement with MAB includes conservation, scientific research, environmental education, stakeholder participation, biodiversity monitoring and sustainable development initiatives.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Government institutions', 'Local authorities', 'Traditional leaders', 'Communities',
                            'Universities', 'Research institutions', 'Environmental organisations',
                            'Tourism stakeholders', 'Private sector', 'Development partners',
                        ]],
                    ],
                ],

                'intergovernmental-hydrological-programme' => [
                    'slug' => 'intergovernmental-hydrological-programme',
                    'name' => 'Intergovernmental Hydrological Programme',
                    'abbr' => 'IHP',
                    'kind' => 'Water sciences programme',
                    'summary' => 'Promoting scientific cooperation and knowledge-sharing in water sciences and sustainable water management.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'UNESCO\'s Intergovernmental Hydrological Programme (IHP) promotes scientific cooperation and knowledge-sharing in water sciences and sustainable water management.',
                            'The programme addresses challenges including water security, climate change, water-related ecosystems and the sustainable management of water resources.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Water security', 'Water science', 'Climate resilience',
                            'Sustainable water management', 'Water education',
                            'Scientific cooperation', 'Research and knowledge exchange',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean institutions, researchers and stakeholders can engage with UNESCO\'s water-related programmes through research, capacity building, knowledge exchange and relevant regional and international initiatives.',
                        ]],
                    ],
                ],

                'science-technology-and-innovation' => [
                    'slug' => 'science-technology-and-innovation',
                    'name' => 'Science, Technology and Innovation',
                    'abbr' => 'STI',
                    'kind' => 'Programme',
                    'summary' => 'Strengthening national science, technology and innovation systems and cooperation among researchers, universities, Government, industry and communities.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Science, technology and innovation contribute to economic development, problem-solving and the creation of new knowledge and opportunities.',
                            'UNESCO promotes stronger national science, technology and innovation systems and encourages cooperation among researchers, universities, Government, industry and communities.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Research and development', 'Innovation', 'Scientific cooperation',
                            'Technology development', 'Knowledge transfer', 'Research capacity',
                            'Young scientists', 'Science–policy linkages',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe\'s national development agenda places importance on science, technology and innovation, including research, innovation hubs, industrialisation and skills development.',
                            'ZIMNATCOM facilitates engagement with relevant UNESCO science initiatives and opportunities.',
                        ]],
                    ],
                ],

                'tech-spark-africa' => [
                    'slug' => 'tech-spark-africa',
                    'name' => 'TECH SPARK Africa',
                    'abbr' => 'TECH SPARK',
                    'kind' => 'Technology Empowerment and Competency Enhancement for Skills, Professional Articulation and Knowledge Innovation',
                    'summary' => 'A regional UNESCO initiative using digital and simulation-based learning to strengthen technical, digital and professional skills.',
                    'featured' => true,
                    'facts' => [
                        ['label' => 'Implementation period', 'value' => '2025 – 2027'],
                        ['label' => 'Participating countries', 'value' => 'Botswana, Namibia and Zimbabwe'],
                        ['label' => 'Zimbabwe institutional partner', 'value' => 'Harare Institute of Technology'],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'TECH SPARK Africa — Technology Empowerment and Competency Enhancement for Skills, Professional Articulation and Knowledge Innovation — is a regional UNESCO initiative that uses digital and simulation-based learning to strengthen technical, digital and professional skills.',
                            'The project is being implemented from 2025 to 2027 in Botswana, Namibia and Zimbabwe.',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'In Zimbabwe, the project includes the Harare Institute of Technology as an institutional partner.',
                            'The initiative is strengthening the use of simulation-based learning and digital technologies in STEM-related tertiary education. UNESCO and the Harare Institute of Technology have already collaborated on training educators in simulation learning technologies.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Strengthen STEM skills',
                            'Develop digital competencies',
                            'Enhance teachers\' digital skills',
                            'Support simulation-based learning',
                            'Strengthen higher technical education',
                            'Promote university–industry cooperation',
                            'Improve youth employability',
                        ]],
                    ],
                ],

                'open-science' => [
                    'slug' => 'open-science',
                    'name' => 'Open Science',
                    'kind' => 'Programme',
                    'summary' => 'Promoting greater accessibility, collaboration and sharing in scientific research and knowledge production.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Open Science promotes greater accessibility, collaboration and sharing in scientific research and knowledge production.',
                            'It encourages wider access to scientific knowledge, research outputs, data, infrastructure and resources while promoting responsible and ethical research.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Increase access to scientific knowledge',
                            'Promote research collaboration',
                            'Encourage open access',
                            'Strengthen research visibility',
                            'Promote equitable participation in science',
                            'Support knowledge sharing',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean researchers, universities, libraries and research institutions can engage with UNESCO Open Science initiatives and contribute to the development of more open and inclusive research systems.',
                        ]],
                    ],
                ],
            ],
        ],

        /* ---------------------------------------------------------------- */
        'social-and-human-sciences' => [
            'slug' => 'social-and-human-sciences',
            'name' => 'Social and Human Sciences',
            'eyebrow' => 'Area of Competence',
            'card' => 'Promoting ethics, social inclusion, sport, youth participation, human rights, intercultural dialogue and evidence-informed policymaking.',
            'icon' => 'social',
            'image' => 'images/about-section.jpg',
            'intro' => [
                'UNESCO\'s Social and Human Sciences Sector focuses on building inclusive, peaceful and sustainable societies.',
                'It connects social and human sciences research with policy and practice and addresses issues including ethics, social inclusion, youth participation, inequality, human rights, intercultural dialogue and social transformation.',
            ],
            'priority_areas' => [
                'Ethics of artificial intelligence',
                'Bioethics and the ethics of science',
                'Youth empowerment and participation',
                'Social inclusion, equality and human rights',
                'Sport for development and peace',
                'Intercultural dialogue and social cohesion',
                'Evidence-informed policymaking',
                'Gender equality and disability inclusion',
            ],
            'programmes' => [

                'ethics-of-artificial-intelligence' => [
                    'slug' => 'ethics-of-artificial-intelligence',
                    'name' => 'Ethics of Artificial Intelligence',
                    'abbr' => 'AI Ethics',
                    'kind' => 'Ethics programme',
                    'summary' => 'Promoting an ethical and human-centred approach to artificial intelligence that protects human rights and human dignity.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Artificial Intelligence is increasingly influencing education, science, business, public administration, communication and everyday life.',
                            'UNESCO promotes an ethical and human-centred approach to AI that protects human rights and human dignity while enabling societies to benefit from technological innovation.',
                        ]],
                        ['type' => 'list', 'heading' => 'Key Principles', 'items' => [
                            'Human rights', 'Human dignity', 'Transparency', 'Accountability', 'Fairness',
                            'Inclusion', 'Human oversight', 'Responsible innovation',
                            'Protection against discrimination',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe engages with international discussions around responsible AI, digital transformation, technology governance and the ethical implications of emerging technologies.',
                            'ZIMNATCOM facilitates awareness, information-sharing and engagement with relevant UNESCO initiatives and stakeholders.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Government institutions', 'Universities', 'Researchers', 'Technology companies',
                            'Civil society', 'Policymakers', 'Innovators', 'Young people',
                        ]],
                    ],
                ],

                'bioethics-and-ethics-of-science' => [
                    'slug' => 'bioethics-and-ethics-of-science',
                    'name' => 'Bioethics and Ethics of Science',
                    'kind' => 'Ethics programme',
                    'summary' => 'Promoting ethical approaches to scientific research and emerging technologies that respect human dignity and human rights.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Scientific advancement creates opportunities for improving lives but can also raise complex ethical questions.',
                            'UNESCO promotes ethical approaches to scientific research and emerging technologies that respect human dignity, human rights and responsible scientific practice.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Research ethics', 'Bioethics', 'Human dignity', 'Responsible innovation',
                            'Biotechnology', 'Scientific integrity', 'Public dialogue',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean academic, research, health and scientific institutions can engage in UNESCO-related ethics discussions, capacity building, research and policy dialogue.',
                        ]],
                    ],
                ],

                'youth-empowerment-and-participation' => [
                    'slug' => 'youth-empowerment-and-participation',
                    'name' => 'Youth Empowerment and Participation',
                    'kind' => 'Programme',
                    'summary' => 'Promoting meaningful youth participation in decision-making, knowledge creation, civic engagement and community development.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Young people are important contributors to innovation, social transformation, peace and sustainable development.',
                            'UNESCO promotes meaningful youth participation in decision-making, knowledge creation, civic engagement and community development.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Strengthen youth leadership',
                            'Promote youth participation',
                            'Support youth innovation',
                            'Encourage civic engagement',
                            'Build skills and knowledge',
                            'Promote intergenerational dialogue',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Young people in Zimbabwe can participate in relevant UNESCO youth initiatives, consultations, capacity-building activities, innovation programmes and international networks communicated through ZIMNATCOM and relevant partners.',
                        ]],
                    ],
                ],

                'social-inclusion-equality-and-human-rights' => [
                    'slug' => 'social-inclusion-equality-and-human-rights',
                    'name' => 'Social Inclusion, Equality and Human Rights',
                    'kind' => 'Programme',
                    'summary' => 'Promoting societies where all people can participate fully and enjoy equal opportunities.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'UNESCO promotes societies where all people can participate fully and enjoy equal opportunities.',
                            'The Social and Human Sciences agenda addresses discrimination, inequality, exclusion and barriers to participation.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Equality', 'Gender equality', 'Disability inclusion', 'Human rights',
                            'Social cohesion', 'Intercultural dialogue',
                            'Inclusion of vulnerable and marginalised groups',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean institutions and organisations can engage with UNESCO initiatives that promote inclusion, equality, human rights and social cohesion.',
                        ]],
                    ],
                ],

                'sport' => [
                    'slug' => 'sport',
                    'name' => 'Sport',
                    'abbr' => 'Fit for Life',
                    'kind' => 'UNESCO flagship sports programme',
                    'summary' => 'Harnessing the power of sport for social change and sustainable development through the Fit for Life initiative.',
                    'facts' => [
                        ['label' => 'Flagship initiative', 'value' => 'Fit for Life'],
                        ['label' => 'Alliance membership', 'value' => 'Adopted by over 110 Member States'],
                        ['label' => 'Guiding instrument', 'value' => 'International Charter of Physical Education, Physical Activity and Sport'],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'UNESCO\'s flagship sports programme is Fit for Life, a global initiative launched to harness the power of sport for social change and sustainable development.',
                            'At its heart is the Fit for Life Alliance, a multi-stakeholder coalition adopted by over 110 Member States that focuses on four core priorities: advancing gender equality, promoting disability inclusion, fighting racism, and ensuring safe sport for all.',
                            'Its work is guided by the International Charter of Physical Education, Physical Activity and Sport, which establishes access to sport as a fundamental human right.',
                            'The initiative is driven through a framework of standard-setting, capacity building, and advocacy, involving key partners and policy bodies like the Intergovernmental Committee for Physical Education and Sport (CIGEPS) and ministerial conferences (MINEPS).',
                            'Key programme areas include promoting Quality Physical Education (QPE) in schools, combating inactivity and inequality, and implementing advocacy campaigns such as the ChangetheGame social media campaign, which reached nearly 900 million users.',
                        ]],
                        ['type' => 'list', 'heading' => 'Four Core Priorities', 'items' => [
                            'Advancing gender equality',
                            'Promoting disability inclusion',
                            'Fighting racism',
                            'Ensuring safe sport for all',
                        ]],
                    ],
                ],
            ],
        ],

        /* ---------------------------------------------------------------- */
        'culture' => [
            'slug' => 'culture',
            'name' => 'Culture',
            'eyebrow' => 'Area of Competence',
            'card' => 'Protecting and promoting cultural and natural heritage, intangible cultural heritage, cultural diversity and creative expression.',
            'icon' => 'culture',
            'image' => 'images/programme-culture.jpg',
            'intro' => [
                'Culture is central to identity, creativity, social cohesion and sustainable development.',
                'UNESCO works to protect cultural and natural heritage, safeguard living traditions, promote cultural diversity and strengthen cultural and creative industries.',
                'Zimbabwe\'s engagement with UNESCO\'s Culture Sector includes World Heritage, Intangible Cultural Heritage, biosphere-related cultural landscapes, cultural diversity, creative industries and heritage protection.',
            ],
            'priority_areas' => [
                'World Heritage',
                'Intangible cultural heritage',
                'Diversity of cultural expressions',
                'Cultural and creative industries',
                'Culture and sustainable development',
                'Heritage conservation and management',
                'Creative entrepreneurship',
                'Cultural policy',
            ],
            'programmes' => [

                'world-heritage' => [
                    'slug' => 'world-heritage',
                    'name' => 'World Heritage',
                    'kind' => 'Convention programme',
                    'summary' => 'Identifying, protecting, conserving and transmitting cultural and natural heritage of Outstanding Universal Value.',
                    'facts' => [
                        ['label' => 'Convention ratified by Zimbabwe', 'value' => '1982'],
                        ['label' => 'Properties inscribed', 'value' => '5'],
                    ],
                    'related_heading' => 'Zimbabwe\'s World Heritage properties',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The UNESCO World Heritage Convention seeks to identify, protect, conserve and transmit cultural and natural heritage of Outstanding Universal Value.',
                            'Zimbabwe ratified the World Heritage Convention in 1982 and currently has five properties inscribed on the World Heritage List.',
                        ]],
                        ['type' => 'text', 'heading' => 'Conservation and Management', 'body' => [
                            'World Heritage protection requires cooperation among national institutions, local communities, researchers, conservation authorities, heritage professionals, tourism stakeholders and development partners.',
                            'ZIMNATCOM supports Zimbabwe\'s engagement with UNESCO\'s World Heritage mechanisms, including communication, coordination, reporting and facilitation of relevant UNESCO processes.',
                        ]],
                    ],
                ],

                'intangible-cultural-heritage' => [
                    'slug' => 'intangible-cultural-heritage',
                    'name' => 'Intangible Cultural Heritage',
                    'abbr' => 'ICH',
                    'kind' => 'Convention programme',
                    'summary' => 'Safeguarding living traditions, practices, knowledge, skills and expressions recognised by communities as their cultural heritage.',
                    'facts' => [
                        ['label' => 'Convention ratified by Zimbabwe', 'value' => '2006'],
                        ['label' => 'Elements inscribed', 'value' => '2'],
                    ],
                    'related_heading' => 'Zimbabwe\'s inscribed intangible cultural heritage',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Intangible Cultural Heritage refers to living traditions, practices, knowledge, skills and expressions that communities recognise as part of their cultural heritage.',
                            'These may include oral traditions, performing arts, rituals, festive events, traditional craftsmanship and knowledge concerning nature.',
                            'Zimbabwe ratified UNESCO\'s 2003 Convention for the Safeguarding of the Intangible Cultural Heritage in 2006.',
                            'Zimbabwe currently has two elements inscribed on the Representative List of the Intangible Cultural Heritage of Humanity.',
                        ]],
                        ['type' => 'text', 'heading' => 'Safeguarding Living Heritage', 'body' => [
                            'Safeguarding intangible cultural heritage involves communities and practitioners in identifying, documenting, transmitting and promoting their living heritage.',
                        ]],
                    ],
                ],

                'diversity-of-cultural-expressions' => [
                    'slug' => 'diversity-of-cultural-expressions',
                    'name' => 'Diversity of Cultural Expressions',
                    'kind' => 'Convention programme',
                    'summary' => 'Promoting policies and measures that enable individuals and communities to create, produce, distribute and access diverse cultural expressions.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Cultural diversity is an important part of sustainable and inclusive societies.',
                            'UNESCO promotes policies and measures that enable individuals and communities to create, produce, distribute and access diverse cultural expressions.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Cultural policy', 'Creative expression', 'Artists and cultural practitioners',
                            'Cultural entrepreneurship', 'Cultural industries', 'Access to culture',
                            'Sustainable cultural development',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean cultural institutions, artists, creative enterprises and policymakers can engage with UNESCO initiatives supporting cultural diversity and the development of sustainable cultural ecosystems.',
                        ]],
                    ],
                ],

                'international-fund-for-cultural-diversity' => [
                    'slug' => 'international-fund-for-cultural-diversity',
                    'name' => 'International Fund for Cultural Diversity',
                    'abbr' => 'IFCD',
                    'kind' => 'Funding mechanism',
                    'summary' => 'Supporting projects that strengthen cultural and creative industries and contribute to sustainable development.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The International Fund for Cultural Diversity (IFCD) supports projects that strengthen cultural and creative industries and contribute to sustainable development.',
                            'The Fund supports the development of policies, institutional capacity and cultural sectors in developing countries.',
                        ]],
                        ['type' => 'text', 'heading' => 'Who Can Benefit?', 'body' => [
                            'Eligible Government and non-governmental organisations and other eligible entities can participate in relevant funding opportunities in accordance with UNESCO\'s application requirements.',
                        ]],
                        ['type' => 'text', 'heading' => 'How to Get Involved', 'body' => [
                            'ZIMNATCOM will communicate relevant UNESCO calls and opportunities through its official platforms.',
                        ]],
                    ],
                ],

                'cultural-and-creative-industries' => [
                    'slug' => 'cultural-and-creative-industries',
                    'name' => 'Cultural and Creative Industries',
                    'abbr' => 'CCI',
                    'kind' => 'Programme',
                    'summary' => 'Bringing together creativity, culture, entrepreneurship and innovation to create employment, livelihoods and cultural expression.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Cultural and creative industries bring together creativity, culture, entrepreneurship and innovation.',
                            'They contribute to employment, livelihoods, cultural expression, tourism and economic development.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Music', 'Film', 'Performing arts', 'Visual arts', 'Publishing', 'Design',
                            'Fashion', 'Digital creative content', 'Cultural entrepreneurship',
                            'Creative enterprises',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe has a vibrant cultural and creative sector involving artists, practitioners, enterprises, institutions and communities.',
                            'UNESCO-related engagement can support policy dialogue, capacity development, creative entrepreneurship and the strengthening of cultural ecosystems.',
                        ]],
                    ],
                ],

                'culture-and-sustainable-development' => [
                    'slug' => 'culture-and-sustainable-development',
                    'name' => 'Culture and Sustainable Development',
                    'kind' => 'Programme',
                    'summary' => 'Recognising culture as both a development resource and an important component of sustainable societies.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Culture contributes to sustainable development through heritage conservation, creative industries, tourism, education, community development and social cohesion.',
                            'UNESCO promotes approaches that recognise culture as both a development resource and an important component of sustainable societies.',
                        ]],
                        ['type' => 'list', 'heading' => 'Relevant Areas', 'items' => [
                            'Heritage-based tourism', 'Community participation', 'Cultural entrepreneurship',
                            'Heritage education', 'Cultural mapping', 'Sustainable use of heritage resources',
                            'Local economic development',
                        ]],
                    ],
                ],
            ],
        ],

        /* ---------------------------------------------------------------- */
        'communication-and-information' => [
            'slug' => 'communication-and-information',
            'name' => 'Communication and Information',
            'eyebrow' => 'Area of Competence',
            'card' => 'Promoting access to information, media development, freedom of expression, media and information literacy, documentary heritage and responsible digital transformation.',
            'icon' => 'communication',
            'image' => 'images/programme-communication.jpg',
            'intro' => [
                'UNESCO\'s Communication and Information Sector promotes freedom of expression, access to information, media development, media and information literacy, documentary heritage and inclusive knowledge societies.',
                'In Zimbabwe, these areas are relevant to the development of informed citizens, resilient media ecosystems, accessible information and responsible digital participation.',
                'ZIMNATCOM facilitates engagement between UNESCO and relevant national stakeholders and promotes access to UNESCO programmes, standards, information and opportunities.',
            ],
            'priority_areas' => [
                'Media development and pluralism',
                'Freedom of expression and access to information',
                'Safety of journalists',
                'Media and information literacy',
                'Documentary heritage',
                'Digital inclusion and information ethics',
                'Responsible digital transformation and AI',
                'Inclusive knowledge societies',
            ],
            'programmes' => [

                'ipdc' => [
                    'slug' => 'ipdc',
                    'name' => 'International Programme for the Development of Communication',
                    'abbr' => 'IPDC',
                    'kind' => 'Intergovernmental programme',
                    'summary' => 'UNESCO\'s intergovernmental programme supporting media development, independent and pluralistic media and professional journalism.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The International Programme for the Development of Communication (IPDC) is UNESCO\'s intergovernmental programme supporting media development.',
                            'It promotes independent and pluralistic media and contributes to stronger media systems, professional journalism, access to information and community media.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Strengthen media development',
                            'Promote independent and pluralistic media',
                            'Support professional journalism',
                            'Strengthen media institutions',
                            'Improve access to information',
                            'Support community media',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean media institutions, journalists, civil society, academic institutions and other stakeholders can engage with relevant IPDC initiatives and opportunities.',
                        ]],
                        ['type' => 'text', 'heading' => 'Role of ZIMNATCOM', 'body' => [
                            'ZIMNATCOM facilitates engagement with UNESCO and communicates relevant opportunities, information and initiatives to national stakeholders.',
                        ]],
                    ],
                ],

                'information-for-all-programme' => [
                    'slug' => 'information-for-all-programme',
                    'name' => 'Information for All Programme',
                    'abbr' => 'IFAP',
                    'kind' => 'Intergovernmental programme',
                    'summary' => 'Promoting universal and equitable access to information and knowledge, and inclusive knowledge societies.',
                    'facts' => [
                        ['label' => 'National platform', 'value' => 'Zimbabwe National Committee for IFAP'],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The Information for All Programme (IFAP) promotes universal and equitable access to information and knowledge.',
                            'The programme addresses challenges related to information access, digital inclusion, information ethics, preservation and the development of inclusive knowledge societies.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Information access', 'Digital inclusion', 'Information ethics',
                            'Information preservation', 'Digital literacy', 'Knowledge societies', 'Open access',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe engages with IFAP through national stakeholders and relevant information and knowledge initiatives.',
                            'The Zimbabwe National Committee for IFAP provides a platform for national dialogue and engagement around information-related issues.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Government institutions', 'Libraries', 'Archives', 'Universities',
                            'Research institutions', 'Civil society', 'Information professionals', 'Communities',
                        ]],
                    ],
                ],

                'memory-of-the-world' => [
                    'slug' => 'memory-of-the-world',
                    'name' => 'Memory of the World',
                    'abbr' => 'MoW',
                    'kind' => 'Programme',
                    'summary' => 'Promoting the preservation and accessibility of documentary heritage of world significance.',
                    'facts' => [
                        ['label' => 'Zimbabwe inscriptions on the International Register', 'value' => '1'],
                    ],
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'The Memory of the World Programme promotes the preservation and accessibility of documentary heritage.',
                            'Documentary heritage includes manuscripts, archives, audiovisual materials, books, photographs, recordings and other records that have significant cultural or historical value.',
                            'UNESCO\'s International Memory of the World Register recognises documentary heritage of world significance and outstanding universal value.',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe has one inscription on the Memory of the World International Register.',
                            'The programme provides opportunities to raise awareness of documentary heritage, strengthen preservation practices and promote access to important historical records.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Archives', 'Libraries', 'Museums', 'Universities', 'Research institutions',
                            'Government agencies', 'Heritage organisations',
                        ]],
                        ['type' => 'text', 'heading' => 'Role of ZIMNATCOM', 'body' => [
                            'ZIMNATCOM facilitates Zimbabwe\'s engagement with UNESCO\'s Memory of the World Programme and supports communication, coordination and relevant nomination and reporting processes.',
                        ]],
                    ],
                ],

                'freedom-of-expression-and-media-development' => [
                    'slug' => 'freedom-of-expression-and-media-development',
                    'name' => 'Freedom of Expression and Media Development',
                    'kind' => 'Programme',
                    'summary' => 'Promoting environments in which journalists and media organisations operate independently and responsibly, and citizens access diverse information.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Freedom of expression and access to information are fundamental to open, inclusive and informed societies.',
                            'UNESCO promotes environments in which journalists and media organisations can operate independently and responsibly and where citizens can access diverse sources of information.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'Freedom of expression', 'Media pluralism', 'Access to information',
                            'Journalism', 'Media policy', 'Professional standards', 'Media development',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean stakeholders engage with UNESCO\'s work on freedom of expression, media development and access to information through relevant national, regional and international platforms.',
                        ]],
                        ['type' => 'text', 'heading' => 'Role of ZIMNATCOM', 'body' => [
                            'ZIMNATCOM serves as a liaison and coordination mechanism between UNESCO and relevant national stakeholders and facilitates access to UNESCO information, standards and opportunities.',
                        ]],
                    ],
                ],

                'safety-of-journalists' => [
                    'slug' => 'safety-of-journalists',
                    'name' => 'Safety of Journalists and the Issue of Impunity',
                    'kind' => 'Programme',
                    'summary' => 'Raising awareness of threats against media professionals and the issue of impunity for crimes committed against journalists.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Journalists play an important role in enabling societies to access information, participate in public debate and understand issues affecting their communities.',
                            'UNESCO promotes the safety of journalists and works to raise awareness of threats against media professionals and the issue of impunity for crimes committed against journalists.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Promote journalist safety',
                            'Raise awareness of risks faced by journalists',
                            'Encourage stronger protection mechanisms',
                            'Address impunity',
                            'Promote environments conducive to journalism',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwe can engage with UNESCO initiatives concerning journalist safety, media freedom, professional standards and the protection of journalists through relevant national stakeholders and international platforms.',
                        ]],
                        [
                            'type' => 'text',
                            'heading' => 'Role of ZIMNATCOM',
                            'callout' => true,
                            'body' => [
                                'ZIMNATCOM does not serve as a journalist protection or law-enforcement institution. Its role is to facilitate engagement between UNESCO and relevant national stakeholders and to communicate UNESCO resources, standards, programmes and opportunities.',
                            ],
                        ],
                    ],
                ],

                'media-and-information-literacy' => [
                    'slug' => 'media-and-information-literacy',
                    'name' => 'Media and Information Literacy',
                    'abbr' => 'MIL',
                    'kind' => 'Programme',
                    'summary' => 'Enabling people to access, analyse, critically evaluate, create and responsibly use information and media.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Media and Information Literacy (MIL) enables people to access, analyse, critically evaluate, create and responsibly use information and media.',
                            'In an increasingly digital information environment, MIL contributes to informed citizenship, critical thinking and resilience against misinformation and disinformation.',
                        ]],
                        ['type' => 'list', 'heading' => 'Objectives', 'items' => [
                            'Strengthen critical thinking',
                            'Promote responsible information use',
                            'Improve digital literacy',
                            'Support informed citizenship',
                            'Address misinformation and disinformation',
                            'Promote ethical participation in digital spaces',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'MIL can be promoted through education, public awareness, teacher development, media organisations, libraries, civil society and community initiatives.',
                        ]],
                        ['type' => 'list', 'heading' => 'Who Can Participate?', 'items' => [
                            'Students', 'Teachers', 'Journalists', 'Libraries', 'Civil society',
                            'Researchers', 'Media practitioners', 'The general public',
                        ]],
                    ],
                ],

                'digital-transformation-and-ai' => [
                    'slug' => 'digital-transformation-and-ai',
                    'name' => 'Digital Transformation and Artificial Intelligence',
                    'kind' => 'Programme',
                    'summary' => 'Promoting responsible, ethical and inclusive digital transformation that protects human rights while expanding opportunity.',
                    'blocks' => [
                        ['type' => 'text', 'heading' => 'Overview', 'body' => [
                            'Digital technologies and Artificial Intelligence are transforming how people learn, work, communicate and access information.',
                            'UNESCO promotes responsible, ethical and inclusive digital transformation that protects human rights while expanding opportunities created by technology.',
                        ]],
                        ['type' => 'list', 'heading' => 'Areas of Focus', 'items' => [
                            'AI ethics', 'Digital inclusion', 'AI literacy', 'Digital governance',
                            'Information integrity', 'Responsible innovation', 'Digital skills',
                            'Emerging technologies',
                        ]],
                        ['type' => 'text', 'heading' => 'Zimbabwe\'s Engagement', 'body' => [
                            'Zimbabwean stakeholders can engage with UNESCO discussions, programmes, capacity-building initiatives and policy processes relating to digital transformation and responsible AI.',
                            'ZIMNATCOM facilitates communication and engagement with relevant UNESCO initiatives and national stakeholders.',
                        ]],
                    ],
                ],
            ],
        ],
    ],

    /* =====================================================================
       UNESCO in Zimbabwe — designations and recognised initiatives
       ===================================================================== */

    'heritage' => [
        'eyebrow' => 'UNESCO in Zimbabwe',
        'lead' => 'UNESCO\'s work in Zimbabwe takes many forms, from heritage conservation and biodiversity protection to education, research, student well-being, media development and digital transformation.',
        'body' => 'This section brings together Zimbabwe\'s UNESCO-recognised sites, networks, programmes and initiatives.',
        'member_state_body' => [
            'Zimbabwe has been a Member State of UNESCO since 1980. UNESCO\'s engagement in Zimbabwe spans education, sciences, culture, social and human sciences, and communication and information.',
            'Zimbabwe currently has five properties inscribed on the UNESCO World Heritage List, two biosphere reserves, three UNESCO Chairs and UNITWIN networks, two elements on the Representative List of the Intangible Cultural Heritage of Humanity, and one inscription on the Memory of the World International Register.',
        ],

        'stats' => [
            ['value' => '5', 'label' => 'World Heritage properties', 'detail' => 'Cultural and natural properties of Outstanding Universal Value'],
            ['value' => '2', 'label' => 'Biosphere reserves', 'detail' => 'Middle Zambezi and Chimanimani'],
            ['value' => '3', 'label' => 'UNESCO Chairs and UNITWIN networks', 'detail' => 'Academic cooperation associated with Zimbabwe'],
            ['value' => '2', 'label' => 'Intangible cultural heritage elements', 'detail' => 'On the Representative List of the Intangible Cultural Heritage of Humanity'],
            ['value' => '1', 'label' => 'Memory of the World inscription', 'detail' => 'On the International Register of documentary heritage'],
        ],

        'collections' => [

            'world-heritage' => [
                'slug' => 'world-heritage',
                'label' => 'World Heritage',
                'icon' => 'monument',
                'summary' => 'Five properties inscribed on the UNESCO World Heritage List, ranging from the stone-built settlements of Great Zimbabwe and Khami to the granite landscape of the Matobo Hills, the Zambezi floodplains of Mana Pools, and Mosi-oa-Tunya / Victoria Falls.',
                'meta_label' => 'Inscribed',
                'convention' => 'Zimbabwe ratified the World Heritage Convention in 1982.',
                'index_route' => 'heritage.collection',
                'show_route' => 'heritage.show',
                'items' => [

                    'great-zimbabwe-national-monument' => [
                        'slug' => 'great-zimbabwe-national-monument',
                        'name' => 'Great Zimbabwe National Monument',
                        'short_name' => 'Great Zimbabwe',
                        'inscribed' => '1986',
                        'type' => 'Cultural property',
                        'location' => 'Masvingo Province',
                        'summary' => 'One of Africa\'s most important archaeological and historical sites, representing the achievements of an important centre of civilisation in southern Africa.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Great Zimbabwe National Monument is one of Zimbabwe\'s most important archaeological and cultural heritage sites.',
                                'The monument represents the remains of a major stone-built settlement and provides important evidence of the development of complex societies in southern Africa.',
                                'Great Zimbabwe was inscribed on the UNESCO World Heritage List in 1986.',
                            ]],
                            ['type' => 'text', 'heading' => 'Why It Matters', 'body' => [
                                'Great Zimbabwe is an important symbol of Zimbabwe\'s history, identity and architectural heritage.',
                                'Its stone structures, archaeological remains and cultural landscape provide valuable opportunities for education, research, conservation and sustainable tourism.',
                            ]],
                            ['type' => 'text', 'heading' => 'Conservation', 'body' => [
                                'The preservation of Great Zimbabwe requires ongoing conservation, research, responsible tourism and community engagement.',
                                'UNESCO\'s World Heritage Centre records international assistance approved in 2026 for preservation work at Great Zimbabwe.',
                            ]],
                        ],
                    ],

                    'khami-ruins-national-monument' => [
                        'slug' => 'khami-ruins-national-monument',
                        'name' => 'Khami Ruins National Monument',
                        'short_name' => 'Khami Ruins',
                        'inscribed' => '1986',
                        'type' => 'Cultural property',
                        'location' => 'Near Bulawayo',
                        'summary' => 'An important archaeological site providing evidence of the development of complex settlements and stone-building traditions in the region.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Khami Ruins National Monument is an important archaeological site located near Bulawayo.',
                                'The site contains the remains of a major stone-built settlement and demonstrates sophisticated building traditions and social organisation.',
                                'Khami was inscribed on the UNESCO World Heritage List in 1986.',
                            ]],
                            ['type' => 'text', 'heading' => 'Heritage Significance', 'body' => [
                                'The site provides important evidence for understanding the history, architecture, settlement patterns and cultural development of southern Africa.',
                            ]],
                            ['type' => 'text', 'heading' => 'Conservation and Sustainable Use', 'body' => [
                                'Protecting Khami requires conservation, research, heritage education, community participation and responsible tourism.',
                            ]],
                        ],
                    ],

                    'matobo-hills' => [
                        'slug' => 'matobo-hills',
                        'name' => 'Matobo Hills',
                        'short_name' => 'Matobo Hills',
                        'inscribed' => '2003',
                        'type' => 'Cultural landscape',
                        'location' => 'Matabeleland South Province',
                        'summary' => 'A cultural and natural landscape of exceptional significance, recognised for its granite rock formations, biodiversity, archaeology and cultural associations.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Matobo Hills is a cultural and natural landscape of exceptional significance.',
                                'The area is characterised by distinctive granite rock formations, rich biodiversity, archaeological evidence and longstanding cultural and spiritual associations.',
                                'Matobo Hills was inscribed on the UNESCO World Heritage List in 2003.',
                            ]],
                            ['type' => 'text', 'heading' => 'Heritage and Culture', 'body' => [
                                'The landscape contains archaeological evidence and rock art while remaining culturally significant to local communities.',
                            ]],
                            ['type' => 'text', 'heading' => 'Conservation', 'body' => [
                                'The protection of Matobo requires cooperation between heritage and conservation authorities, communities, traditional leaders, researchers and tourism stakeholders.',
                            ]],
                        ],
                    ],

                    'mana-pools-sapi-and-chewore' => [
                        'slug' => 'mana-pools-sapi-and-chewore',
                        'name' => 'Mana Pools National Park, Sapi and Chewore Safari Areas',
                        'short_name' => 'Mana Pools, Sapi and Chewore',
                        'inscribed' => '1984',
                        'type' => 'Natural property',
                        'location' => 'Zambezi Valley',
                        'summary' => 'A natural World Heritage property recognised for its exceptional wildlife, ecosystems and landscape along the Zambezi River.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Mana Pools National Park, Sapi and Chewore Safari Areas form a World Heritage natural property along the Zambezi River.',
                                'The area is recognised for its exceptional wildlife, ecosystems and natural landscapes.',
                                'The property was inscribed in 1984.',
                            ]],
                            ['type' => 'text', 'heading' => 'Conservation', 'body' => [
                                'The site\'s protection depends on biodiversity conservation, scientific monitoring, sustainable tourism and cooperation among conservation authorities, communities and other stakeholders.',
                            ]],
                        ],
                    ],

                    'mosi-oa-tunya-victoria-falls' => [
                        'slug' => 'mosi-oa-tunya-victoria-falls',
                        'name' => 'Mosi-oa-Tunya / Victoria Falls',
                        'short_name' => 'Mosi-oa-Tunya / Victoria Falls',
                        'inscribed' => '1989',
                        'type' => 'Natural property',
                        'location' => 'Zambezi River, Zimbabwe–Zambia border',
                        'summary' => 'One of Africa\'s most renowned natural landmarks, recognised for the dramatic falls and the surrounding riverine landscape.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Mosi-oa-Tunya / Victoria Falls is one of Africa\'s most renowned natural landmarks.',
                                'The site is recognised for the dramatic Victoria Falls and the surrounding riverine landscape.',
                                'The property was inscribed on the UNESCO World Heritage List in 1989.',
                            ]],
                            ['type' => 'text', 'heading' => 'Conservation and Sustainable Tourism', 'body' => [
                                'Protecting the site requires balancing tourism, community interests, environmental conservation and the long-term protection of its Outstanding Universal Value.',
                            ]],
                        ],
                    ],
                ],
            ],

            'biosphere-reserves' => [
                'slug' => 'biosphere-reserves',
                'label' => 'Biosphere Reserves',
                'icon' => 'biosphere',
                'summary' => 'Two biosphere reserves designated under UNESCO\'s Man and the Biosphere Programme, linking biodiversity conservation with sustainable development and community livelihoods.',
                'meta_label' => 'Designated',
                'convention' => 'Zimbabwe participates in the Man and the Biosphere Programme.',
                'index_route' => 'heritage.collection',
                'show_route' => 'heritage.show',
                'items' => [

                    'middle-zambezi-biosphere-reserve' => [
                        'slug' => 'middle-zambezi-biosphere-reserve',
                        'name' => 'Middle Zambezi Biosphere Reserve',
                        'short_name' => 'Middle Zambezi',
                        'inscribed' => '2010',
                        'type' => 'Biosphere reserve',
                        'location' => 'Zambezi Valley',
                        'summary' => 'Zimbabwe\'s first UNESCO Biosphere Reserve, spanning over 3.3 million hectares of the Zambezi Valley and linking conservation with community livelihoods.',
                        'facts' => [
                            ['label' => 'Designated', 'value' => '2010'],
                            ['label' => 'Area', 'value' => 'Over 3.3 million hectares'],
                            ['label' => 'Residents', 'value' => 'Over 250,000 people'],
                        ],
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'The Middle Zambezi Biosphere Reserve forms part of Zimbabwe\'s participation in the UNESCO MAB Programme and provides a framework for linking biodiversity conservation with sustainable development.',
                                'The Biosphere Reserve, inscribed in 2010 as Zimbabwe\'s first UNESCO Biosphere Reserve, spans over 3.3 million hectares across the Zambezi Valley, encompassing iconic protected areas such as Mana Pools National Park and Matusadona National Park.',
                                'Designed under the Man and the Biosphere Programme, it integrates strict conservation core zones with buffer and transition areas where communities engage in sustainable activities like sport hunting, fishing, and CAMPFIRE projects.',
                                'Home to threatened species such as the black rhino and painted wild dog, the Reserve serves as a vital platform for climate research and ecological monitoring while supporting over 250,000 residents.',
                                'By moving beyond exclusive protection models to foster community collaboration, it demonstrates that biodiversity conservation and sustainable livelihoods can coexist, reinforcing Zimbabwe\'s commitment to global sustainability goals.',
                            ]],
                        ],
                    ],

                    'chimanimani-biosphere-reserve' => [
                        'slug' => 'chimanimani-biosphere-reserve',
                        'name' => 'Chimanimani Biosphere Reserve',
                        'short_name' => 'Chimanimani',
                        'inscribed' => 'June 2022',
                        'type' => 'Biosphere reserve',
                        'location' => 'Eastern Highlands, Zimbabwe–Mozambique border',
                        'summary' => 'Zimbabwe\'s second UNESCO Biosphere Reserve, spanning approximately 345,000 hectares of the Eastern Highlands within the Eastern Afromontane biodiversity hotspot.',
                        'facts' => [
                            ['label' => 'Designated', 'value' => 'June 2022'],
                            ['label' => 'Area', 'value' => 'Approximately 345,000 hectares'],
                            ['label' => 'Altitude range', 'value' => '300 m in the Rusitu Valley to over 2,400 m at Mount Binga'],
                            ['label' => 'Communities', 'value' => 'Over 154,000 people, including Ndau and Karanga communities'],
                        ],
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Designated in June 2022, the Chimanimani Biosphere Reserve is Zimbabwe\'s second UNESCO Biosphere Reserve, located in the Eastern Highlands on the border with Mozambique.',
                                'Spanning approximately 345,000 hectares, it encompasses a dramatic altitudinal range from 300 metres in the Rusitu Valley to over 2,400 metres at Mount Binga, supporting diverse ecosystems from tropical moist forests to montane grasslands.',
                                'Recognised as part of the Eastern Afromontane biodiversity hotspot, the reserve hosts high levels of endemic species, including the Chimanimani Mountains violet and medicinal plants like the pepper-bark tree, along with 88 archaeological sites.',
                                'Home to over 154,000 people from diverse communities such as the Ndau and Karanga, the reserve promotes sustainable livelihoods through agroecology, forestry, and tourism, while also building resilience to climate shocks.',
                                'It is also being developed as part of a future transboundary reserve with Mozambique, enhancing its conservation and sustainable development impact.',
                            ]],
                            ['type' => 'text', 'heading' => 'Conservation and Sustainable Development', 'body' => [
                                'Chimanimani\'s landscape supports biodiversity conservation alongside livelihoods and economic activities.',
                                'Communities depend on agriculture, forestry, livestock, forest products and other natural resources, while tourism contributes to local economic opportunities.',
                                'The reserve also contains sites of cultural importance, including sacred pools and springs, burial places, forests, shrines and ancient tunnels.',
                            ]],
                            ['type' => 'text', 'heading' => 'Research and Monitoring', 'body' => [
                                'Research and monitoring activities contribute to understanding vegetation condition, deforestation, catchment health, water resources and wildlife.',
                                'The reserve provides opportunities for cooperation among communities, Government institutions, universities, researchers, conservation organisations and development partners.',
                            ]],
                            ['type' => 'text', 'heading' => 'Role of ZIMNATCOM', 'body' => [
                                'ZIMNATCOM facilitates Zimbabwe\'s engagement with UNESCO\'s MAB Programme and supports coordination, communication, stakeholder engagement, monitoring and reporting related to the national biosphere reserve programme.',
                            ]],
                        ],
                    ],
                ],
            ],

            'intangible-cultural-heritage' => [
                'slug' => 'intangible-cultural-heritage',
                'label' => 'Intangible Cultural Heritage',
                'icon' => 'drum',
                'summary' => 'Two elements inscribed on the Representative List of the Intangible Cultural Heritage of Humanity, safeguarding Zimbabwe\'s living traditions, knowledge and skills.',
                'meta_label' => 'Inscribed',
                'convention' => 'Zimbabwe ratified the 2003 Convention for the Safeguarding of the Intangible Cultural Heritage in 2006.',
                'index_route' => 'heritage.collection',
                'show_route' => 'heritage.show',
                'items' => [

                    'mbende-jerusarema-dance' => [
                        'slug' => 'mbende-jerusarema-dance',
                        'name' => 'Mbende Jerusarema Dance',
                        'short_name' => 'Mbende Jerusarema',
                        'inscribed' => '2008',
                        'type' => 'Performing arts',
                        'location' => 'Practised by the Zezuru Shona people, particularly in parts of eastern Zimbabwe',
                        'summary' => 'A traditional dance characterised by distinctive rhythmic, acrobatic and expressive movements accompanied by drumming and handclapping.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'Mbende Jerusarema is a traditional dance practised by the Zezuru Shona people, particularly in parts of eastern Zimbabwe.',
                                'The dance is characterised by distinctive rhythmic, acrobatic and expressive movements accompanied by drumming, handclapping and other forms of musical expression.',
                                'Mbende Jerusarema was inscribed on UNESCO\'s Representative List of the Intangible Cultural Heritage of Humanity in 2008.',
                            ]],
                            ['type' => 'text', 'heading' => 'Safeguarding', 'body' => [
                                'Safeguarding the dance requires supporting practitioners, transmitting knowledge to younger generations, documenting the tradition and maintaining opportunities for communities to practise and promote it.',
                            ]],
                        ],
                    ],

                    'mbira-sansi' => [
                        'slug' => 'mbira-sansi',
                        'name' => 'Art of Crafting and Playing Mbira/Sansi',
                        'short_name' => 'Mbira/Sansi',
                        'inscribed' => '2020',
                        'type' => 'Traditional craftsmanship and music',
                        'location' => 'Shared by communities in Malawi and Zimbabwe',
                        'summary' => 'A living musical tradition encompassing the knowledge and skills associated with crafting and playing the finger-plucked instrument.',
                        'blocks' => [
                            ['type' => 'text', 'heading' => 'Overview', 'body' => [
                                'The art of crafting and playing Mbira/Sansi is a living musical tradition shared by communities in Malawi and Zimbabwe.',
                                'The tradition encompasses knowledge and skills associated with crafting and playing the finger-plucked musical instrument and its transmission within communities.',
                                'The element was inscribed on UNESCO\'s Representative List in 2020.',
                            ]],
                            ['type' => 'text', 'heading' => 'Safeguarding', 'body' => [
                                'Safeguarding the tradition involves supporting instrument makers and musicians, transmitting knowledge between generations, documenting practices and promoting appreciation of the cultural significance of Mbira/Sansi.',
                            ]],
                        ],
                    ],
                ],
            ],

            'documentary-heritage' => [
                'slug' => 'documentary-heritage',
                'label' => 'Documentary Heritage',
                'icon' => 'archive',
                'summary' => 'Zimbabwe has one inscription on the Memory of the World International Register, recognising documentary heritage of world significance.',
                'meta_label' => 'Register',
                'convention' => 'The Memory of the World Programme promotes the preservation of, and access to, documentary heritage.',
                'index_route' => 'programmes.programme',
                'index_params' => ['sector' => 'communication-and-information', 'programme' => 'memory-of-the-world'],
                'items' => [],
            ],
        ],
    ],

    /* =====================================================================
       UNESCO conventions and normative instruments
       ===================================================================== */

    'conventions' => [
        'lead' => 'UNESCO develops international conventions, recommendations and other normative instruments that guide Member States in areas including education, culture, science, communication and information, and social and human sciences.',
        'body' => 'Zimbabwe\'s engagement with these instruments supports international cooperation and the strengthening of national systems in relevant areas.',
        'areas' => [
            ['name' => 'World Heritage', 'description' => 'Protection of cultural and natural heritage of Outstanding Universal Value.', 'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'culture', 'programme' => 'world-heritage']]],
            ['name' => 'Intangible Cultural Heritage', 'description' => 'Safeguarding living traditions, practices and expressions.', 'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'culture', 'programme' => 'intangible-cultural-heritage']]],
            ['name' => 'Cultural Diversity', 'description' => 'Protection and promotion of the diversity of cultural expressions.', 'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'culture', 'programme' => 'diversity-of-cultural-expressions']]],
            ['name' => 'Protection of Cultural Property', 'description' => 'Safeguarding cultural property in the event of armed conflict and illicit trafficking.', 'route' => null],
            ['name' => 'Education', 'description' => 'Instruments supporting the right to education and equitable quality learning.', 'route' => ['name' => 'programmes.sector', 'params' => ['sector' => 'education']]],
            ['name' => 'Science and Ethics', 'description' => 'Normative frameworks on bioethics, the ethics of science and responsible innovation.', 'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'social-and-human-sciences', 'programme' => 'bioethics-and-ethics-of-science']]],
            ['name' => 'Freedom of Expression', 'description' => 'Standards on freedom of expression, access to information and the safety of journalists.', 'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'communication-and-information', 'programme' => 'freedom-of-expression-and-media-development']]],
            ['name' => 'Information and Knowledge', 'description' => 'Instruments promoting universal access to information and inclusive knowledge societies.', 'route' => ['name' => 'programmes.programme', 'params' => ['sector' => 'communication-and-information', 'programme' => 'information-for-all-programme']]],
        ],
        'engagement_heading' => 'Zimbabwe\'s Engagement',
        'engagement' => 'ZIMNATCOM facilitates communication, coordination and reporting related to Zimbabwe\'s engagement with relevant UNESCO conventions and normative instruments in cooperation with responsible national institutions.',
        'note' => 'The website provides information on UNESCO instruments relevant to Zimbabwe. Additional instruments and resources will be published as they are confirmed by the Secretariat.',
    ],

    /* =====================================================================
       Opportunities
       ===================================================================== */

    'opportunities' => [
        'lead' => 'UNESCO provides opportunities for individuals and institutions to participate in international and national programmes.',
        'body' => 'ZIMNATCOM uses its official communication channels to share opportunities relevant to Zimbabwean stakeholders.',
        'types_heading' => 'Opportunities May Include',
        'types' => [
            'Fellowships', 'Scholarships', 'Grants', 'Research programmes', 'Training',
            'Workshops', 'Conferences', 'Youth programmes', 'Calls for proposals',
            'Calls for nominations', 'Consultations', 'International networks',
        ],
        'applying_heading' => 'Applying for an Opportunity',
        'applying' => [
            'Each opportunity will contain its own eligibility criteria, deadline and application instructions.',
            'Applicants should carefully review the official requirements before submitting an application.',
            'Where applications are required to pass through the National Commission, this will be clearly indicated in the relevant announcement.',
        ],
    ],

    /* =====================================================================
       News, events, publications
       ===================================================================== */

    'news' => [
        'lead' => 'Welcome to the ZIMNATCOM News Centre.',
        'body' => 'This section provides updates on the Commission\'s activities, UNESCO programmes, stakeholder engagements, national and international meetings, field missions, workshops, heritage initiatives and other developments relevant to UNESCO\'s mandate.',
        'categories_heading' => 'News Categories',
        'categories' => [
            'Education', 'Sciences', 'Culture', 'Social and Human Sciences',
            'Communication and Information', 'UNESCO Opportunities', 'Heritage',
            'Partnerships', 'National Commission Activities',
        ],
    ],

    'events' => [
        'lead' => 'The ZIMNATCOM Events Calendar provides information about upcoming meetings, workshops, conferences, commemorations, UNESCO international days and other relevant activities.',
        'fields_heading' => 'Each event listing provides',
        'fields' => [
            'Event title', 'Date', 'Venue', 'Description', 'Organiser',
            'Target participants', 'Registration information', 'Contact details where applicable',
        ],
    ],

    'publications' => [
        'lead' => 'The ZIMNATCOM Publications and Resources Centre provides access to institutional documents and UNESCO-related knowledge resources.',
        'types_heading' => 'Resources May Include',
        'types' => [
            'Annual reports', 'Strategic plans', 'Programme reports', 'Workshop reports',
            'Research publications', 'Policy documents', 'Guidelines', 'UNESCO publications',
            'Conventions and recommendations', 'Newsletters', 'Information brochures',
            'Other approved resources',
        ],
        'note' => 'Resources can be searched and filtered by sector, programme and year.',
    ],

    /* =====================================================================
       Media centre
       ===================================================================== */

    'media' => [
        // Page-header photography, keyed by the first segment of the route name.
        // Files live in public/images/headers/ (1920x1080, optimised).
        'page_headers' => [
            'default' => 'images/headers/cta-section.jpg',
            'about' => 'images/headers/about-section.jpg',
            'programmes' => 'images/headers/programme-education.jpg',
            'heritage' => 'images/headers/news-heritage-conference.jpg',
            'news' => 'images/headers/news-heritage-conference.jpg',
            'events' => 'images/headers/news-digital-education.jpg',
            'publications' => 'images/headers/news-science-partnership.jpg',
            'opportunities' => 'images/headers/programme-science.jpg',
            'media' => 'images/headers/programme-communication.jpg',
            'partnerships' => 'images/headers/cta-section.jpg',
            'contact' => 'images/headers/about-section.jpg',
            'search' => 'images/headers/hero-bg.jpg',
        ],

        // Hero banner carousel. These image entries stand in until the
        // Secretariat supplies footage; swap any entry for a video, e.g.
        //   ['type' => 'video', 'src' => 'videos/hero-01.mp4',
        //    'poster' => 'images/hero-01.jpg', 'caption' => 'ZIMNATCOM at work'],
        // Right-hand half of the hero banner: a rotating set of photographs.
        'hero_images' => [
            ['type' => 'image', 'src' => 'images/about-section.jpg', 'caption' => ''],
            ['type' => 'image', 'src' => 'images/cta-section.jpg', 'caption' => ''],
            ['type' => 'image', 'src' => 'images/programme-education.jpg', 'caption' => ''],
        ],

        'hero_slides' => [
            ['type' => 'video', 'src' => 'videos/zimflag.mp4', 'caption' => ''],
            // Add entries below to make this a rotating carousel, e.g.
            // ['type' => 'video', 'src' => 'videos/clip-02.mp4', 'poster' => 'images/poster.jpg', 'caption' => 'Caption'],
            // ['type' => 'image', 'src' => 'images/photo.jpg', 'caption' => 'Community engagement'],
        ],

        'lead' => 'The ZIMNATCOM Media Centre provides access to official photographs, videos, speeches, press releases and other communication materials.',
        'photo_heading' => 'Photo Gallery',
        'photo_lead' => 'Explore photographs from:',
        'photo_categories' => [
            'ZIMNATCOM events', 'UNESCO activities', 'Field missions', 'Stakeholder meetings',
            'Heritage sites', 'Workshops', 'Conferences', 'Community engagements',
        ],
        'video_heading' => 'Video Gallery',
        'video_lead' => 'The Video Gallery features:',
        'video_categories' => [
            'Interviews', 'Programme features', 'Event highlights', 'Awareness materials',
            'Institutional messages', 'UNESCO-related videos',
        ],
        'note' => 'Official photographs, videos and press materials are published by the ZIMNATCOM Secretariat. Media enquiries can be submitted through the contact page.',
    ],

    /* =====================================================================
       Partnerships
       ===================================================================== */

    'partnerships' => [
        'lead' => 'UNESCO\'s mandate can only be advanced through cooperation.',
        'body' => [
            'ZIMNATCOM works with a broad range of partners, including Government institutions, universities, research organisations, cultural institutions, media organisations, civil society, communities, development partners and the private sector.',
        ],
        'areas_heading' => 'Areas for Partnership',
        'areas_lead' => 'Potential areas of cooperation include:',
        'areas' => [
            'Education', 'Research', 'Science and innovation', 'Heritage conservation',
            'Culture', 'Media development', 'Digital transformation', 'Youth empowerment',
            'Information access', 'Sustainable development', 'Capacity building',
        ],
        'cta' => 'Organisations interested in partnering with ZIMNATCOM can contact the Commission with information about their area of interest and proposed collaboration.',
        'partners_heading' => 'Who We Work With',
        'partners' => [
            ['group' => 'Government', 'items' => ['Ministries, departments and agencies', 'Local authorities', 'National institutions']],
            ['group' => 'Education and research', 'items' => ['Universities', 'Colleges and schools', 'Research organisations']],
            ['group' => 'Culture and heritage', 'items' => ['Cultural institutions', 'Heritage and conservation bodies', 'Communities and traditional leaders']],
            ['group' => 'Media and civil society', 'items' => ['Media organisations', 'Civil society organisations', 'Professional associations']],
            ['group' => 'Development', 'items' => ['Development partners', 'Private sector', 'International networks']],
        ],
    ],

    /* =====================================================================
       Editorial / institutional metadata used across the site
       ===================================================================== */

    'meta' => [
        'default_description' => 'The Zimbabwe National Commission for UNESCO (ZIMNATCOM) is the national link between the Government of Zimbabwe and UNESCO, coordinating programmes across education, sciences, social and human sciences, culture, and communication and information.',
        'keywords' => 'ZIMNATCOM, Zimbabwe National Commission for UNESCO, UNESCO Zimbabwe, education, sciences, culture, heritage, World Heritage, biosphere reserve, intangible cultural heritage, Harare',
    ],
];
