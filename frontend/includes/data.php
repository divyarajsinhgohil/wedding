<?php
/**
 * Sample data for the design. Field names match database/wedease.sql so each
 * array can later be swapped for a PDO query, e.g.
 *   $categories = $pdo->query("SELECT * FROM categories WHERE status='active'")->fetchAll();
 */

// categories table (same 12 rows as the SQL seed) + vendor_count / image for display
$categories = [
    ['id' => 1,  'name' => 'Wedding Venues',            'slug' => 'wedding-venues',          'icon' => 'fas fa-landmark',            'description' => 'Banquet halls, palaces, resorts and lawns.',               'vendor_count' => 186, 'from' => 90000,  'image' => 'hero_couple.jpg'],
    ['id' => 2,  'name' => 'Decoration',                'slug' => 'decoration',              'icon' => 'fas fa-paint-brush',         'description' => 'Mandap decor, floral stages, lighting and themes.',        'vendor_count' => 142, 'from' => 35000,  'image' => 'wedding_ceremony.jpg'],
    ['id' => 3,  'name' => 'Photography & Videography', 'slug' => 'photography-videography', 'icon' => 'fas fa-camera',              'description' => 'Candid photos, pre-wedding shoots and wedding films.',     'vendor_count' => 214, 'from' => 40000,  'image' => 'reception_party.jpg'],
    ['id' => 4,  'name' => 'Catering',                  'slug' => 'catering',                'icon' => 'fas fa-utensils',            'description' => 'Multi-cuisine buffets, live counters, traditional feasts.', 'vendor_count' => 128, 'from' => 650,    'image' => 'reception_party.jpg', 'unit' => 'per plate'],
    ['id' => 5,  'name' => 'Bridal Makeup',             'slug' => 'bridal-makeup',           'icon' => 'fas fa-magic',               'description' => 'HD and airbrush makeup, hairstyling and draping.',         'vendor_count' => 167, 'from' => 15000,  'image' => 'bride_portrait.jpg'],
    ['id' => 6,  'name' => 'Mehndi Artists',            'slug' => 'mehndi-artists',          'icon' => 'fas fa-hand-sparkles',       'description' => 'Bridal henna designs and guest mehndi.',                   'vendor_count' => 95,  'from' => 8000,   'image' => 'haldi_ceremony.jpg'],
    ['id' => 7,  'name' => 'Clothing & Jewellery',      'slug' => 'clothing-jewellery',      'icon' => 'fas fa-gem',                 'description' => 'Bridal lehengas, sherwanis and designer jewellery.',       'vendor_count' => 103, 'from' => 25000,  'image' => 'groom_portrait.jpg'],
    ['id' => 8,  'name' => 'DJ & Music',                'slug' => 'dj-music',                'icon' => 'fas fa-music',               'description' => 'Wedding DJs, sangeet sound, dhol and live bands.',        'vendor_count' => 88,  'from' => 18000,  'image' => 'sangeet_night.jpg'],
    ['id' => 9,  'name' => 'Invitation Cards',          'slug' => 'invitation-cards',        'icon' => 'fas fa-envelope-open-text',  'description' => 'Printed and digital wedding invitations.',                  'vendor_count' => 64,  'from' => 60,     'image' => null, 'unit' => 'per card'],
    ['id' => 10, 'name' => 'Florists',                  'slug' => 'florists',                'icon' => 'fas fa-spa',                 'description' => 'Garlands, varmalas and venue floral work.',                'vendor_count' => 71,  'from' => 9000,   'image' => null],
    ['id' => 11, 'name' => 'Transport',                 'slug' => 'transport',               'icon' => 'fas fa-car',                 'description' => 'Luxury and vintage cars, guest shuttles.',                 'vendor_count' => 52,  'from' => 12000,  'image' => null],
    ['id' => 12, 'name' => 'Wedding Cakes',             'slug' => 'wedding-cakes',           'icon' => 'fas fa-birthday-cake',       'description' => 'Multi-tier cakes and dessert tables.',                     'vendor_count' => 47,  'from' => 6000,   'image' => null],
];

// vendors table (+ joined category, rating summary, image)
$vendors = [
    ['id' => 1, 'business_name' => 'Lakeside Palace Udaipur',  'category' => 'Wedding Venues',            'category_slug' => 'wedding-venues',          'city' => 'Udaipur',   'starting_price' => 250000, 'price_unit' => 'per event', 'experience_years' => 14, 'rating' => 4.9, 'reviews' => 212, 'is_featured' => 1, 'image' => 'hero_couple.jpg',       'tagline' => 'Lake-facing courtyards for up to 800 guests'],
    ['id' => 2, 'business_name' => 'Gulmohar Decor Studio',    'category' => 'Decoration',                'category_slug' => 'decoration',              'city' => 'Jaipur',    'starting_price' => 65000,  'price_unit' => 'per event', 'experience_years' => 9,  'rating' => 4.8, 'reviews' => 148, 'is_featured' => 1, 'image' => 'wedding_ceremony.jpg',  'tagline' => 'Marigold mandaps and theme lighting'],
    ['id' => 3, 'business_name' => 'Frame & Phera Films',      'category' => 'Photography & Videography', 'category_slug' => 'photography-videography', 'city' => 'Ahmedabad', 'starting_price' => 55000,  'price_unit' => 'per day',   'experience_years' => 7,  'rating' => 4.9, 'reviews' => 176, 'is_featured' => 1, 'image' => 'reception_party.jpg',   'tagline' => 'Candid stills and cinematic 4K films'],
    ['id' => 4, 'business_name' => 'Ananya Bridal Artistry',   'category' => 'Bridal Makeup',             'category_slug' => 'bridal-makeup',           'city' => 'Surat',     'starting_price' => 25000,  'price_unit' => 'per look',  'experience_years' => 8,  'rating' => 4.7, 'reviews' => 133, 'is_featured' => 1, 'image' => 'bride_portrait.jpg',    'tagline' => 'Airbrush makeup with trial session'],
    ['id' => 5, 'business_name' => 'Rang Mehndi House',        'category' => 'Mehndi Artists',            'category_slug' => 'mehndi-artists',          'city' => 'Vadodara',  'starting_price' => 12000,  'price_unit' => 'per event', 'experience_years' => 11, 'rating' => 4.8, 'reviews' => 97,  'is_featured' => 0, 'image' => 'haldi_ceremony.jpg',    'tagline' => 'Bridal henna plus a team for guests'],
    ['id' => 6, 'business_name' => 'Beat Baraat DJs',          'category' => 'DJ & Music',                'category_slug' => 'dj-music',                'city' => 'Mumbai',    'starting_price' => 35000,  'price_unit' => 'per night', 'experience_years' => 6,  'rating' => 4.6, 'reviews' => 84,  'is_featured' => 0, 'image' => 'sangeet_night.jpg',     'tagline' => 'Sangeet sound, lights and live dhol'],
    ['id' => 7, 'business_name' => 'Royal Threads Couture',    'category' => 'Clothing & Jewellery',      'category_slug' => 'clothing-jewellery',      'city' => 'Delhi',     'starting_price' => 85000,  'price_unit' => 'per outfit','experience_years' => 18, 'rating' => 4.7, 'reviews' => 121, 'is_featured' => 0, 'image' => 'groom_portrait.jpg',    'tagline' => 'Custom sherwanis and bridal lehengas'],
    ['id' => 8, 'business_name' => 'Annapurna Caterers',       'category' => 'Catering',                  'category_slug' => 'catering',                'city' => 'Ahmedabad', 'starting_price' => 850,    'price_unit' => 'per plate', 'experience_years' => 21, 'rating' => 4.8, 'reviews' => 264, 'is_featured' => 1, 'image' => 'reception_party.jpg',   'tagline' => 'Gujarati, Rajasthani and live chaat'],
    ['id' => 9, 'business_name' => 'Sunset Haveli Resort',     'category' => 'Wedding Venues',            'category_slug' => 'wedding-venues',          'city' => 'Jaipur',    'starting_price' => 180000, 'price_unit' => 'per event', 'experience_years' => 10, 'rating' => 4.6, 'reviews' => 158, 'is_featured' => 0, 'image' => 'wedding_ceremony.jpg',  'tagline' => 'Heritage haveli with garden lawns'],
];

// wedding_features table (same rows as config/migrate.php seed)
$features = [
    ['id' => 1,  'category_id' => 1,  'name' => 'Royal Banquet Hall & Lawn Venue',      'description' => 'Spacious wedding venue with bridal suite & parking',   'base_price' => 150000, 'price_unit' => 'per event'],
    ['id' => 2,  'category_id' => 2,  'name' => 'Floral Mandap & Stage Decoration',     'description' => 'Fresh marigold & rose mandap with LED theme lighting',  'base_price' => 65000,  'price_unit' => 'per event'],
    ['id' => 3,  'category_id' => 3,  'name' => 'Candid Photography & 4K Wedding Film', 'description' => 'Full-day coverage, drone shoot & printed album',        'base_price' => 55000,  'price_unit' => 'per event'],
    ['id' => 4,  'category_id' => 4,  'name' => 'Royal Multi-Cuisine Wedding Catering', 'description' => '35+ dishes with live chaat & dessert counters',         'base_price' => 120000, 'price_unit' => 'per event'],
    ['id' => 5,  'category_id' => 5,  'name' => 'HD & Airbrush Bridal Makeup',          'description' => 'Includes trial session, hairstyling & draping',         'base_price' => 25000,  'price_unit' => 'per event'],
    ['id' => 6,  'category_id' => 6,  'name' => 'Bridal & Guest Mehndi Artists',        'description' => 'Traditional & Arabic bridal henna + guest artists',     'base_price' => 15000,  'price_unit' => 'per event'],
    ['id' => 7,  'category_id' => 7,  'name' => 'Designer Bridal Lehenga & Sherwani',   'description' => 'Custom-fitted wedding attire & jewellery rental',       'base_price' => 85000,  'price_unit' => 'per package'],
    ['id' => 8,  'category_id' => 8,  'name' => 'DJ, Sound System & Punjabi Dhol',      'description' => 'Sangeet night DJ setup, lighting & live dhol',          'base_price' => 35000,  'price_unit' => 'per event'],
    ['id' => 9,  'category_id' => 9,  'name' => 'Custom Printed & Digital Invitations', 'description' => '200 luxury invitation cards + WhatsApp e-invite',       'base_price' => 18000,  'price_unit' => 'per package'],
    ['id' => 10, 'category_id' => 10, 'name' => 'Fresh Flower Varmala & Florist Decor', 'description' => 'Exotic rose varmalas, car decor & bouquets',            'base_price' => 22000,  'price_unit' => 'per event'],
    ['id' => 11, 'category_id' => 11, 'name' => 'Luxury Wedding Car & Guest Transport', 'description' => 'Decorated vintage/luxury car + guest shuttle',          'base_price' => 28000,  'price_unit' => 'per event'],
    ['id' => 12, 'category_id' => 12, 'name' => 'Multi-Tier Designer Wedding Cake',     'description' => '3-tier custom fondant wedding cake & cupcakes',         'base_price' => 16000,  'price_unit' => 'per event'],
];

$cities = ['Udaipur', 'Jaipur', 'Ahmedabad', 'Surat', 'Vadodara', 'Mumbai', 'Delhi'];

// Logged-in customer sample (users + wedding_plans)
$customer = [
    'name'           => 'Diya Mehta',
    'email'          => 'diya@example.com',
    'phone'          => '+91 98765 43210',
    'plan_title'     => 'Aarav & Diya',
    'bride_name'     => 'Diya Mehta',
    'groom_name'     => 'Aarav Shah',
    'wedding_date'   => '2027-02-14',
    'venue_location' => 'Lakeside Palace, Udaipur',
    'estimated_budget' => 1800000,
];

// budgets table
$budgetItems = [
    ['category_name' => 'Venue',                'estimated_amount' => 500000, 'actual_amount' => 480000, 'notes' => 'Advance paid'],
    ['category_name' => 'Catering',             'estimated_amount' => 420000, 'actual_amount' => 255000, 'notes' => '300 guests × ₹850'],
    ['category_name' => 'Decoration',           'estimated_amount' => 180000, 'actual_amount' => 65000,  'notes' => 'Mandap + stage'],
    ['category_name' => 'Photography',          'estimated_amount' => 150000, 'actual_amount' => 110000, 'notes' => '2-day package'],
    ['category_name' => 'Clothing & Jewellery', 'estimated_amount' => 300000, 'actual_amount' => 185000, 'notes' => 'Lehenga ordered'],
    ['category_name' => 'Makeup & Mehndi',      'estimated_amount' => 60000,  'actual_amount' => 25000,  'notes' => ''],
    ['category_name' => 'Music & DJ',           'estimated_amount' => 50000,  'actual_amount' => 0,      'notes' => 'Shortlisting'],
    ['category_name' => 'Invitations',          'estimated_amount' => 40000,  'actual_amount' => 18000,  'notes' => ''],
];

// guests table
$guests = [
    ['guest_name' => 'Rohan Mehta',     'phone' => '+91 98250 11223', 'email' => 'rohan.m@example.com',  'side' => 'bride',  'rsvp_status' => 'attending', 'party' => 4],
    ['guest_name' => 'Kavya Shah',      'phone' => '+91 99090 44556', 'email' => 'kavya@example.com',    'side' => 'groom',  'rsvp_status' => 'attending', 'party' => 2],
    ['guest_name' => 'Nikhil Patel',    'phone' => '+91 97230 77889', 'email' => '',                     'side' => 'mutual', 'rsvp_status' => 'pending',   'party' => 3],
    ['guest_name' => 'Meera Joshi',     'phone' => '+91 98980 22334', 'email' => 'meera.j@example.com',  'side' => 'bride',  'rsvp_status' => 'declined',  'party' => 1],
    ['guest_name' => 'Arjun Desai',     'phone' => '+91 90990 55667', 'email' => 'arjun@example.com',    'side' => 'groom',  'rsvp_status' => 'attending', 'party' => 5],
    ['guest_name' => 'Priya Trivedi',   'phone' => '+91 98790 88990', 'email' => '',                     'side' => 'bride',  'rsvp_status' => 'pending',   'party' => 2],
    ['guest_name' => 'Sameer Kapoor',   'phone' => '+91 99250 33445', 'email' => 'sameer.k@example.com', 'side' => 'groom',  'rsvp_status' => 'attending', 'party' => 2],
    ['guest_name' => 'Ishita Raval',    'phone' => '+91 97120 66778', 'email' => 'ishita@example.com',   'side' => 'mutual', 'rsvp_status' => 'pending',   'party' => 1],
];

// tasks table, grouped for display
$taskGroups = [
    '9–12 months before' => [
        ['title' => 'Set the overall wedding budget',      'due_date' => '2026-03-01', 'is_completed' => 1],
        ['title' => 'Book the wedding venue',              'due_date' => '2026-04-15', 'is_completed' => 1],
        ['title' => 'Draft the first guest list',          'due_date' => '2026-05-01', 'is_completed' => 1],
    ],
    '3–6 months before' => [
        ['title' => 'Book photographer and videographer',  'due_date' => '2026-09-10', 'is_completed' => 1],
        ['title' => 'Order bridal lehenga',                'due_date' => '2026-10-01', 'is_completed' => 1],
        ['title' => 'Finalise caterer and tasting menu',   'due_date' => '2026-11-20', 'is_completed' => 0],
        ['title' => 'Shortlist DJ for sangeet night',      'due_date' => '2026-12-01', 'is_completed' => 0],
    ],
    '1–2 months before' => [
        ['title' => 'Send invitations to all guests',      'due_date' => '2026-12-20', 'is_completed' => 0],
        ['title' => 'Bridal makeup trial',                 'due_date' => '2027-01-05', 'is_completed' => 0],
        ['title' => 'Confirm guest transport and rooms',   'due_date' => '2027-01-20', 'is_completed' => 0],
    ],
    'Wedding week' => [
        ['title' => 'Final headcount to caterer',          'due_date' => '2027-02-07', 'is_completed' => 0],
        ['title' => 'Pack the wedding-day emergency kit',  'due_date' => '2027-02-12', 'is_completed' => 0],
    ],
];

// bookings table (+ joined vendor / service names)
$bookings = [
    ['booking_code' => 'WED-2026-7F3A', 'vendor' => 'Lakeside Palace Udaipur', 'service' => 'Palace Courtyard – Full Day',  'category' => 'Wedding Venues',            'event_date' => '2027-02-14', 'guest_count' => 300, 'total_amount' => 480000, 'status' => 'confirmed', 'payment_status' => 'partial', 'image' => 'hero_couple.jpg'],
    ['booking_code' => 'WED-2026-21C9', 'vendor' => 'Frame & Phera Films',     'service' => 'Two-Day Candid + Film',        'category' => 'Photography & Videography', 'event_date' => '2027-02-13', 'guest_count' => 300, 'total_amount' => 110000, 'status' => 'confirmed', 'payment_status' => 'paid',    'image' => 'reception_party.jpg'],
    ['booking_code' => 'WED-2026-9B10', 'vendor' => 'Annapurna Caterers',      'service' => 'Royal Gujarati Thali',         'category' => 'Catering',                  'event_date' => '2027-02-14', 'guest_count' => 300, 'total_amount' => 255000, 'status' => 'pending',   'payment_status' => 'unpaid',  'image' => 'reception_party.jpg'],
    ['booking_code' => 'WED-2026-4D72', 'vendor' => 'Gulmohar Decor Studio',   'service' => 'Marigold Mandap Package',      'category' => 'Decoration',                'event_date' => '2027-02-14', 'guest_count' => 300, 'total_amount' => 65000,  'status' => 'pending',   'payment_status' => 'unpaid',  'image' => 'wedding_ceremony.jpg'],
    ['booking_code' => 'WED-2026-0E55', 'vendor' => 'Beat Baraat DJs',         'service' => 'Sangeet Night DJ + Dhol',      'category' => 'DJ & Music',                'event_date' => '2027-02-12', 'guest_count' => 200, 'total_amount' => 35000,  'status' => 'rejected',  'payment_status' => 'unpaid',  'image' => 'sangeet_night.jpg'],
];

$testimonials = [
    ['name' => 'Riya & Karan',   'city' => 'Udaipur',   'text' => 'We compared four venues side by side, sent requests on a Sunday night and had two confirmations by Tuesday. The budget tracker kept both families on the same page.', 'image' => 'hero_couple.jpg'],
    ['name' => 'Sneha & Vikram', 'city' => 'Ahmedabad', 'text' => 'The guest list with RSVP status saved us from a spreadsheet nightmare. 420 guests, and we knew the exact headcount for the caterer a week early.',     'image' => 'wedding_ceremony.jpg'],
    ['name' => 'Ananya & Dev',   'city' => 'Jaipur',    'text' => 'Building a package with an instant estimate made the first conversation with our parents easy. We knew what was realistic before calling anyone.',         'image' => 'sangeet_night.jpg'],
];
