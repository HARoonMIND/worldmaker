-- Homepage Contents MySQL Queries
INSERT INTO homepage_contents (section_name, content_key, content_value, content_type, sort_order, is_active,
                               created_at, updated_at)
VALUES ('hero', 'main_title', 'Find Your Dream Civil Engineering Job', 'text', 1, 1, NOW(), NOW()),
       ('hero', 'subtitle', 'Connecting Talent with Opportunities in Construction Industry', 'text', 2, 1, NOW(),
        NOW()),
       ('hero', 'search_placeholder_job', 'Job Title or Keywords', 'text', 3, 1, NOW(), NOW()),
       ('hero', 'search_placeholder_location', 'Location', 'text', 4, 1, NOW(), NOW()),
       ('hero', 'search_button', 'Search Jobs', 'text', 5, 1, NOW(), NOW()),
       ('hero', 'browse_all_text', 'Browse All Jobs', 'text', 6, 1, NOW(), NOW()),
       ('hero', 'employers_text', 'For Employers', 'text', 7, 1, NOW(), NOW()),
       ('category', 'title', 'Browse Jobs By Category', 'text', 1, 1, NOW(), NOW()),
       ('category', 'subtitle', 'Find perfect opportunity in your field of expertise', 'text', 2, 1, NOW(), NOW()),
       ('featured_jobs', 'title', 'Featured Job Openings', 'text', 1, 1, NOW(), NOW()),
       ('featured_jobs', 'subtitle', 'Latest opportunities from top employers', 'text', 2, 1, NOW(), NOW()),
       ('contact', 'email', 'contact@worldmakers.in', 'text', 1, 1, NOW(), NOW()),
       ('contact', 'phone', '+91 1234567890', 'text', 2, 1, NOW(), NOW());

-- Homepage Categories MySQL Queries
INSERT INTO homepage_categories (title, description, icon_class, color, link_url, sort_order, is_active, created_at,
                                 updated_at)
VALUES ('Contractors', 'Find top contractor positions across major construction projects', 'fas fa-building', '#e74c3c',
        NULL, 1, 1, NOW(), NOW()),
       ('Builders', 'Explore opportunities with leading building companies', 'fas fa-hammer', '#3498db', NULL, 2, 1,
        NOW(), NOW()),
       ('Valuers', 'Join property valuation and assessment teams', 'fas fa-balance-scale', '#2ecc71', NULL, 3, 1, NOW(),
        NOW()),
       ('Designers & Planners', 'Creative roles in architectural design and urban planning', 'fas fa-drafting-compass',
        '#f39c12', NULL, 4, 1, NOW(), NOW()),
       ('Tender', 'Tendering and procurement specialist positions', 'fas fa-gavel', '#9b59b6', NULL, 5, 1, NOW(),
        NOW()),
       ('Property Dealers', 'Real estate and property management opportunities', 'fas fa-home', '#1abc9c', NULL, 6, 1,
        NOW(), NOW()),
       ('Other Companies', 'Diverse opportunities in related industries', 'fas fa-industry', '#e67e22', NULL, 7, 1,
        NOW(), NOW()),
       ('Other', 'Additional civil engineering opportunities', 'fas fa-recycle', '#16a085', NULL, 8, 1, NOW(), NOW());

-- Homepage Stats MySQL Queries
INSERT INTO homepage_stats (title, number, description, icon_class, sort_order, is_active, created_at, updated_at)
VALUES ('Jobs Posted', '5000+', NULL, NULL, 1, 1, NOW(), NOW()),
       ('Companies', '2500+', NULL, NULL, 2, 1, NOW(), NOW()),
       ('Candidates', '10000+', NULL, NULL, 3, 1, NOW(), NOW()),
       ('Jobs Filled', '3000+', NULL, NULL, 4, 1, NOW(), NOW());
