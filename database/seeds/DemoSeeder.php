<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Builds a complete, synthetic demo network: sellers, companies, products with
 * placeholder photography, a follow graph, supplier reviews, a Q&A board, a few
 * chat rows and one back-office login.
 *
 * Everything here is invented. Names, companies, addresses and copy are
 * fictional, and every address uses example.com / example.org. The seeder reads
 * nothing from the recovered production dump.
 *
 * Passwords are stored in the legacy md5 format the 2016 auth code expects.
 * AuthController verifies that format and upgrades the row to bcrypt on the
 * first successful login, so the demo does not need to know which hashing
 * scheme is currently in app/.
 *
 * The seeder refuses to touch a database that already has users: it is a
 * one-time bootstrap, not a merge. Re-run it with `php artisan migrate:refresh
 * --seed`.
 */
class DemoSeeder extends Seeder
{
    /** Password shared by every seeded account. Documented in docs/RUNNING.md. */
    const DEMO_PASSWORD = 'demo1234';

    const SELLER_EMAIL = 'seller01@example.com';
    const BUYER_EMAIL = 'buyer01@example.org';
    const ADMIN_USERNAME = 'demo-admin';

    /** @var array country name => [phone code, region id] */
    private $countries = array(
        'United Arab Emirates' => array('+971', 1),
        'India'                => array('+91', 2),
        'Turkey'               => array('+90', 3),
        'Germany'              => array('+49', 3),
        'Vietnam'              => array('+84', 2),
        'Brazil'               => array('+55', 4),
        'Kenya'                => array('+254', 5),
        'China'                => array('+86', 2),
    );

    private $regions = array(1 => 'Middle East', 2 => 'Asia', 3 => 'Europe and CIS', 4 => 'Americas', 5 => 'Africa');

    /** @var array city list per country, used for users and company profiles */
    private $cities = array(
        'United Arab Emirates' => array('Dubai', 'Sharjah'),
        'India'                => array('Mumbai', 'Surat', 'Tiruppur'),
        'Turkey'               => array('Istanbul', 'Izmir'),
        'Germany'              => array('Hamburg', 'Dortmund'),
        'Vietnam'              => array('Ho Chi Minh City', 'Hanoi'),
        'Brazil'               => array('Sao Paulo', 'Curitiba'),
        'Kenya'                => array('Nairobi', 'Mombasa'),
        'China'                => array('Ningbo', 'Qingdao'),
    );

    private $firstNames = array(
        'Amina', 'Bilal', 'Chen', 'Daniela', 'Emeka', 'Farah', 'Gustavo', 'Hana',
        'Ibrahim', 'Jonas', 'Kavya', 'Lucas', 'Mariam', 'Nikhil', 'Olga', 'Pedro',
        'Rania', 'Sergio', 'Tariq', 'Yuki',
    );

    private $lastNames = array(
        'Abadi', 'Bekker', 'Castellanos', 'Duarte', 'Eriksen', 'Farooq', 'Gallo',
        'Haddad', 'Ionescu', 'Jansen', 'Kaur', 'Lindgren', 'Moreno', 'Nakamura',
        'Okafor', 'Petrov', 'Quintero', 'Rahman', 'Silva', 'Tanaka',
    );

    private $companyPrefixes = array(
        'Blue Cedar', 'Red Mesa', 'Golden Delta', 'Silver Kite', 'North Gate',
        'Harbour Line', 'Cedar Peak', 'Bright Loom', 'Iron Orchid', 'Sunrise Bay',
        'Copper Field', 'Green Terrace', 'Amber Route', 'White Sail', 'Palm Court',
        'Stone Bridge', 'Clearwater', 'Grey Falcon', 'Juniper Lane', 'Mango Hill',
    );

    private $companySuffixes = array('Trading', 'Exports', 'Supply Co', 'Industries');

    /** @var array 8 categories, each with 3 subcategories and product vocabulary */
    private $categories = array(
        array(
            'name' => 'Raw Materials and Chemicals',
            'subs' => array('Industrial Resins', 'Metal Ingots', 'Specialty Chemicals'),
            'nouns' => array('Polymer Granules', 'Aluminium Billets', 'Caustic Soda Flakes', 'Epoxy Resin', 'Copper Cathode', 'Titanium Dioxide'),
            'mods' => array('Industrial Grade', 'Export Grade', 'Bulk Packed', 'Low Moisture', 'High Purity', 'Standard Spec'),
        ),
        array(
            'name' => 'Textiles and Apparel',
            'subs' => array('Cotton Fabrics', 'Knitwear', 'Uniforms'),
            'nouns' => array('Cotton Canvas Roll', 'Combed Yarn', 'Polo Shirts', 'Work Trousers', 'Denim Fabric', 'Knit Cardigan'),
            'mods' => array('Combed', 'Heavy Weight', 'Ring Spun', 'Pre Shrunk', 'Dyed', 'Bleached'),
        ),
        array(
            'name' => 'Food and Beverages',
            'subs' => array('Dry Goods', 'Beverages', 'Oils and Fats'),
            'nouns' => array('Basmati Rice', 'Green Coffee Beans', 'Sunflower Oil', 'Black Tea', 'Dried Apricots', 'Cane Sugar'),
            'mods' => array('Premium', 'Organic', 'Cold Pressed', 'Food Grade', 'Bulk Bag', 'Single Origin'),
        ),
        array(
            'name' => 'Home and Kitchen',
            'subs' => array('Cookware', 'Storage', 'Tableware'),
            'nouns' => array('Steel Stock Pot', 'Glass Storage Jar', 'Ceramic Dinner Plate', 'Bamboo Cutting Board', 'Vacuum Flask', 'Cutlery Set'),
            'mods' => array('Stainless', 'Heat Resistant', 'Stackable', 'Matte Finish', 'Bulk Carton', 'Hotel Grade'),
        ),
        array(
            'name' => 'Packaging and Printing',
            'subs' => array('Corrugated Boxes', 'Labels', 'Flexible Film'),
            'nouns' => array('Corrugated Carton', 'Paper Carry Bag', 'Shrink Film Roll', 'Kraft Mailer', 'Bopp Tape', 'Adhesive Label'),
            'mods' => array('Double Wall', 'Recycled', 'Printed', 'Food Safe', 'Heavy Duty', 'Custom Size'),
        ),
        array(
            'name' => 'Electronics and Components',
            'subs' => array('Passive Components', 'Cables', 'Lighting'),
            'nouns' => array('Usb Charger Board', 'Led Driver', 'Copper Cable Reel', 'Toggle Switch', 'Heat Sink', 'Sensor Module'),
            'mods' => array('RoHS', 'Low Voltage', 'Industrial', 'Compact', 'Sealed', 'Oem Grade'),
        ),
        array(
            'name' => 'Beauty and Personal Care',
            'subs' => array('Skin Care', 'Hair Care', 'Soaps'),
            'nouns' => array('Shea Butter Cream', 'Argan Shampoo', 'Glycerine Soap Bar', 'Face Serum', 'Beard Oil', 'Body Lotion'),
            'mods' => array('Unscented', 'Cold Process', 'Paraben Free', 'Travel Size', 'Bulk Drum', 'Retail Ready'),
        ),
        array(
            'name' => 'Industrial Tools',
            'subs' => array('Hand Tools', 'Power Tools', 'Safety Gear'),
            'nouns' => array('Torque Wrench', 'Angle Grinder', 'Safety Helmet', 'Impact Drill', 'Tool Chest', 'Work Gloves'),
            'mods' => array('Chrome Vanadium', 'Heavy Duty', 'Corded', 'Ansi Rated', 'Workshop', 'Contractor'),
        ),
    );

    private $forumCategories = array(
        'trading-basics'    => 'Trading Basics',
        'shipping-logistics' => 'Shipping and Logistics',
        'product-sourcing'  => 'Product Sourcing',
        'payments-finance'  => 'Payments and Finance',
        'packaging'         => 'Packaging',
        'site-questions'    => 'Marketplace Questions',
    );

    private $forumTags = array(
        'import' => 'Import', 'export' => 'Export', 'shipping' => 'Shipping',
        'customs' => 'Customs', 'sourcing' => 'Sourcing', 'pricing' => 'Pricing',
        'packaging' => 'Packaging', 'samples' => 'Samples', 'freight' => 'Freight',
        'payments' => 'Payments',
    );

    private $threads = array(
        array(
            'title' => 'What deposit do you ask for on a first order?',
            'slug' => 'first-order-deposit-terms',
            'description' => 'A new buyer wants a trial order of about 400 units. We normally ask for 30 percent up front, but they pushed back and offered payment on delivery. What terms do you use with buyers you have never traded with?',
            'categories' => array(1, 4), 'tags' => array(1, 6),
        ),
        array(
            'title' => 'Cheapest reliable way to ship 200 kg to Rotterdam',
            'slug' => 'shipping-200kg-to-rotterdam',
            'description' => 'We are quoting a small furniture accessories order to a buyer in the Netherlands. Air freight looks too expensive and a full container is out of the question. Is consolidated sea freight worth the extra three weeks?',
            'categories' => array(2), 'tags' => array(3, 9),
        ),
        array(
            'title' => 'How do you verify a supplier before paying a deposit?',
            'slug' => 'verify-supplier-before-deposit',
            'description' => 'I found a packaging supplier through a directory and the price is good, but the company is new to us. What checks do you run before sending money to someone you have only met online?',
            'categories' => array(3, 4), 'tags' => array(5, 10),
        ),
        array(
            'title' => 'Best carton spec for glassware exports',
            'slug' => 'carton-spec-for-glassware',
            'description' => 'Our last shipment of glass jars arrived with two broken pieces out of sixty. We are using single wall cartons with paper dividers. Should we move to double wall, or is the problem the inner packaging?',
            'categories' => array(5, 2), 'tags' => array(7, 3),
        ),
        array(
            'title' => 'Do buyers expect a sample fee to be refunded?',
            'slug' => 'sample-fee-refund-policy',
            'description' => 'We charge a small sample fee plus freight and refund it against the first bulk order. Some buyers ask for free samples outright. What is the norm in your category?',
            'categories' => array(1, 3), 'tags' => array(8, 6),
        ),
        array(
            'title' => 'Freight forwarder recommendations for Vietnam to Europe',
            'slug' => 'freight-forwarder-vietnam-europe',
            'description' => 'We are moving two pallets a month from Ho Chi Minh City to Hamburg. Our current forwarder is reliable but slow to answer. Has anyone found a smaller forwarder that still handles customs properly?',
            'categories' => array(2), 'tags' => array(9, 4),
        ),
        array(
            'title' => 'Is a letter of credit realistic for a 12,000 dollar order?',
            'slug' => 'letter-of-credit-small-order',
            'description' => 'A buyer in Kenya asked for a letter of credit on a twelve thousand dollar order. The bank fees look large relative to the order. At what order size does an LC start to make sense?',
            'categories' => array(4), 'tags' => array(10, 1),
        ),
        array(
            'title' => 'How detailed should a product listing be?',
            'slug' => 'how-detailed-product-listing',
            'description' => 'We list about twenty products and the descriptions are two lines each. Buyers keep asking for weight, carton size and lead time. Which fields do you always publish on a listing?',
            'categories' => array(6, 1), 'tags' => array(6, 8),
        ),
        array(
            'title' => 'Customs paperwork for a mixed container',
            'slug' => 'customs-paperwork-mixed-container',
            'description' => 'Our next shipment mixes three product families in one container. The broker asked for a separate commercial invoice per family. Is that normal, or are we over-complicating the paperwork?',
            'categories' => array(2, 5), 'tags' => array(4, 1),
        ),
        array(
            'title' => 'When is it worth exhibiting at a trade fair?',
            'slug' => 'trade-fair-worth-it',
            'description' => 'A regional trade fair wants about four thousand dollars for a small stand. We are a two person trading company. For those who have exhibited, did the leads justify the cost?',
            'categories' => array(1, 6), 'tags' => array(5, 7),
        ),
        array(
            'title' => 'Counter-offers: how far do you move on price?',
            'slug' => 'how-far-to-move-on-price',
            'description' => 'A buyer countered at fifteen percent below our quote. Our margin at that level is thin but positive. Do you hold the price or protect the relationship with a smaller concession?',
            'categories' => array(1, 4), 'tags' => array(6, 10),
        ),
        array(
            'title' => 'Handling a delayed shipment without losing the buyer',
            'slug' => 'delayed-shipment-communication',
            'description' => 'Our container is three weeks late because of a carrier rollover. The buyer has a retail deadline. What do you offer to keep the account after a delay like this?',
            'categories' => array(2, 4), 'tags' => array(3, 9),
        ),
    );

    private $answerTexts = array(
        'We ask for 30 percent with the order and the balance against the bill of lading. On a first order we will accept 20 percent if the buyer covers the inspection fee.',
        'Ask for a video call from the factory floor and a copy of their export licence. If either is refused, walk away.',
        'Consolidated sea freight worked well for us at that size. Add two weeks to the quote and tell the buyer up front.',
        'Double wall cartons fixed most of our breakage. The dividers matter as much as the board grade.',
        'We refund sample fees against the first bulk order above a minimum value. Buyers accept that more often than you would expect.',
        'Our forwarder answers within a day and handles the customs entry themselves. I can share the contact if you message me.',
        'Below about twenty thousand dollars the bank fees usually outweigh the protection. A deposit plus inspection is cheaper.',
        'Publish carton dimensions, gross weight, MOQ and lead time. Those four fields cut most of our back and forth.',
        'One invoice per product family is normal for a mixed container. The broker is not over-complicating it.',
        'Trade fairs paid off for us only when we had a specific product to show. A generic stand was a waste of money.',
        'We hold the price and offer a slightly larger quantity instead. Discounting on the first order sets the expectation.',
        'Tell the buyer the moment you know, not when the deadline passes. A partial air shipment of the best sellers can save the account.',
    );

    private $reviewTexts = array(
        'Clear communication throughout the order and the goods matched the samples.',
        'Shipped two days later than agreed but kept us informed and packed everything well.',
        'Good quality for the price. Documentation was complete and easy to process.',
        'Small mix-up on one carton, resolved quickly with a credit on the next order.',
        'Reliable supplier. We have ordered three times and the specification has not drifted.',
        'Responsive on messaging and flexible about the carton marking we asked for.',
        'Prices are firm but the quality is consistent, which matters more to us.',
        'First order went smoothly. Paperwork arrived before the container did.',
    );

    private $emailTemplates = array(
        'welcome_email_subject' => 'Welcome to the Ishto demo',
        'welcome_email' => 'Hello {name}, your demo Ishto account is ready. This installation is seeded with synthetic data only: no real accounts, products or messages. Explore the catalogue, the Q&A board and the profiles, then delete the container when you are done.',
        'password_reset_subject' => 'Reset your demo password',
        'password_reset' => 'Hello {name}, a password reset was requested for this demo account. In this seeded installation no mail is really sent; check storage/logs/laravel.log for the message body.',
    );

    public function run()
    {
        // Refresh the placeholder files first: this is cheap, idempotent, and
        // repairs a checkout where public/upload was emptied.
        $this->copyImages();

        if (DB::table('users')->count() > 0) {
            $this->note('users table already has rows - demo data left untouched. Use "php artisan migrate:refresh --seed" for a clean rebuild.');
            return;
        }

        DB::transaction(function () {
            $countryIds = $this->seedGeography();
            $categoryIds = $this->seedTaxonomy($countryIds);
            $userIds = $this->seedPeople($countryIds);
            $this->seedCompanies($userIds, $countryIds);
            $this->seedProducts($userIds, $categoryIds);
            $this->seedFollows($userIds);
            $this->seedReviews($userIds);
            $this->seedForum($userIds);
            $this->seedChat();
            $this->seedSupportTables();
        });

        $this->note('Demo data seeded: 44 users, 40 companies, 120 products, 60 follow edges, 30 reviews, 12 Q&A threads.');
        $this->note('Sign in as ' . self::SELLER_EMAIL . ' / ' . self::DEMO_PASSWORD . ' (or any sellerNN@example.com).');
    }

    /**
     * Copy the committed placeholder PNGs into the upload directories the
     * application reads. Filename prefixes are the ones the 2016 upload code
     * writes: thumb_list_, thumb_detail_, thumb_detail_carousel_, thumb_.
     */
    private function copyImages()
    {
        $source = base_path('database/seed-assets');
        if (!is_dir($source)) {
            throw new RuntimeException('Missing ' . $source . '. Run: python3 scripts/generate-seed-images.py');
        }

        $maps = array(
            array('product/original', 'upload/itm_image', ''),
            array('product/list', 'upload/itm_thumb', 'thumb_list_'),
            array('product/detail', 'upload/itm_thumb', 'thumb_detail_'),
            array('product/carousel', 'upload/itm_thumb', 'thumb_detail_carousel_'),
            array('user/original', 'upload/user_img', ''),
            array('user/thumb', 'upload/user_thumb', 'thumb_'),
            array('cover', 'upload/cover_img', ''),
        );

        $copied = 0;
        foreach ($maps as $map) {
            list($from, $to, $prefix) = $map;
            $destination = public_path($to);
            if (!is_dir($destination) && !mkdir($destination, 0775, true)) {
                throw new RuntimeException('Cannot create upload directory ' . $destination);
            }

            foreach (glob($source . '/' . $from . '/*.png') as $file) {
                $target = $destination . '/' . $prefix . basename($file);
                if (!copy($file, $target)) {
                    throw new RuntimeException('Cannot copy ' . $file . ' to ' . $target);
                }
                $copied++;
            }
        }

        $this->note('Copied ' . $copied . ' placeholder images into public/upload/.');
    }

    private function seedGeography()
    {
        $regionRows = array();
        foreach ($this->regions as $id => $name) {
            $regionRows[] = array('rid' => $id, 'rname' => $name);
        }
        DB::table('tbl_region')->insert($regionRows);

        $rows = array();
        $index = 0;
        foreach ($this->countries as $name => $meta) {
            $index++;
            $rows[] = array(
                'ctr_id' => $index,
                'rid' => $meta[1],
                'ctr_code' => strtoupper(substr($meta[0], 1, 3)),
                'ctr_name' => $name,
                'ctr_pid' => $meta[0],
                'ctr_image' => '',
                'ctr_status' => 1,
                'fuel_cost' => 0,
            );
        }
        DB::table('countries')->insert($rows);

        $ids = array();
        foreach (array_keys($this->countries) as $name) {
            $ids[$name] = DB::table('countries')->where('ctr_name', $name)->value('ctr_id');
        }

        return $ids;
    }

    /**
     * @return array category name => array('id' => int, 'subs' => array(name => id))
     */
    private function seedTaxonomy($countryIds)
    {
        $now = date('Y-m-d H:i:s');
        $result = array();

        foreach ($this->categories as $category) {
            $categoryId = DB::table('tbl_category')->insertGetId(array(
                'cntry_id' => 0,
                'c_name' => $category['name'],
                'c_img' => '',
                'c_status' => 1,
            ));

            $subs = array();
            foreach ($category['subs'] as $subName) {
                $subs[$subName] = DB::table('tbl_subcat')->insertGetId(array(
                    'i_catid' => $categoryId,
                    'i_subctname' => $subName,
                    'i_image' => '',
                    'gimg' => '',
                    'i_crdate' => $now,
                    'i_status' => 1,
                ));
            }

            $result[$category['name']] = array('id' => $categoryId, 'subs' => $subs);

            // Every category is offered in each of the six trading countries.
            $mapping = array();
            foreach (array_slice($countryIds, 0, 6) as $countryId) {
                $mapping[] = array('ctr_id' => $countryId, 'cat_id' => $categoryId);
            }
            DB::table('tbl_category_country')->insert($mapping);
        }

        return $result;
    }

    /**
     * 40 sellers spread over six countries plus four buyer accounts that make
     * the reviews, follows and Q&A feel like a network rather than a catalogue.
     *
     * @return array list of user ids, sellers first
     */
    private function seedPeople($countryIds)
    {
        $password = md5(self::DEMO_PASSWORD);
        $countryList = array_keys($this->countries);
        $tradingCountries = array_slice($countryList, 0, 6);

        $userIds = array();

        for ($i = 0; $i < 40; $i++) {
            $country = $tradingCountries[$i % 6];
            $cityList = $this->cities[$country];
            $city = $cityList[$i % count($cityList)];
            $first = $this->firstNames[$i % count($this->firstNames)];
            $last = $this->lastNames[($i + 7 * intval($i / 20)) % count($this->lastNames)];
            $number = $i + 1;
            $createdAt = sprintf('2016-%02d-%02d 10:%02d:00', ($i % 12) + 1, ($i % 27) + 1, $i % 60);

            $userIds[] = (int) DB::table('users')->insertGetId(array(
                'u_uniqid' => sprintf('%06d', 100000 + $number),
                'u_name' => strtolower($first . '.' . $last . sprintf('%02d', $number)),
                'u_firstnm' => $first,
                'u_lastnm' => $last,
                'u_email' => 'seller' . sprintf('%02d', $number) . '@example.com',
                'u_wrkemail' => 'sales' . sprintf('%02d', $number) . '@example.com',
                'u_pass' => $password,
                'u_addr' => ($number * 4) . ' Example Trade Street',
                'u_phone' => '5000' . sprintf('%04d', $number),
                'u_mcode' => '',
                'u_mvcode' => '',
                'u_zip' => sprintf('%05d', 10000 + $number),
                'u_city' => $city,
                'u_state' => $city,
                'u_country' => $countryIds[$country],
                'u_image' => 'demo-user-' . sprintf('%02d', $number) . '.png',
                'cover_img' => 'demo-cover-' . (($number % 6) + 1) . '.png',
                'u_verify' => (string) $number,
                'u_status' => 1,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'device_id' => '',
                'platform' => 0,
                'bedge' => 0,
                'u_description' => 'Fictional trading company account created for the Ishto demo. Wholesale enquiries only.',
                'u_subject' => 'Wholesale enquiry',
                'u_link' => 'https://example.com/' . strtolower($first . '-' . $last),
            ));
        }

        $buyers = array(
            array('Ravi', 'Menon', 'Oman'),
            array('Sofia', 'Almeida', 'Portugal'),
            array('Kenji', 'Watanabe', 'Japan'),
            array('Leila', 'Haddad', 'Jordan'),
        );

        foreach ($buyers as $offset => $buyer) {
            $number = 41 + $offset;
            $createdAt = sprintf('2017-0%d-1%d 09:15:00', ($offset % 9) + 1, $offset);
            $userIds[] = (int) DB::table('users')->insertGetId(array(
                'u_uniqid' => sprintf('%06d', 100000 + $number),
                'u_name' => strtolower($buyer[0] . '.' . $buyer[1]) . '01',
                'u_firstnm' => $buyer[0],
                'u_lastnm' => $buyer[1],
                'u_email' => 'buyer' . sprintf('%02d', $offset + 1) . '@example.org',
                'u_wrkemail' => 'buyer' . sprintf('%02d', $offset + 1) . '@example.org',
                'u_pass' => $password,
                'u_addr' => '18 Example Buyer Road',
                'u_phone' => '6000' . sprintf('%04d', $number),
                'u_mcode' => '',
                'u_mvcode' => '',
                'u_zip' => sprintf('%05d', 30000 + $number),
                'u_city' => $buyer[2],
                'u_state' => $buyer[2],
                'u_country' => $countryIds['United Arab Emirates'],
                'u_image' => 'demo-user-' . sprintf('%02d', $number) . '.png',
                'cover_img' => 'demo-cover-' . (($number % 6) + 1) . '.png',
                'u_verify' => '',
                'u_status' => 1,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'device_id' => '',
                'platform' => 0,
                'bedge' => 0,
                'u_description' => 'Fictional buyer account used to populate the Ishto demo Q&A board.',
                'u_subject' => 'Buying enquiry',
                'u_link' => '',
            ));
        }

        return $userIds;
    }

    private function seedCompanies($userIds, $countryIds)
    {
        $countryNames = array_keys($this->countries);
        $rows = array();

        for ($i = 0; $i < 40; $i++) {
            $country = $countryNames[$i % 6];
            $cityList = $this->cities[$country];
            $prefix = $this->companyPrefixes[$i % count($this->companyPrefixes)];
            $suffix = $this->companySuffixes[intval($i / count($this->companyPrefixes)) % count($this->companySuffixes)];

            $rows[] = array(
                'u_id' => $userIds[$i],
                'c_name' => $prefix . ' ' . $suffix . ' FZE',
                'c_address' => 'Unit ' . (100 + $i) . ', Example Industrial Park',
                'c_city' => $cityList[$i % count($cityList)],
                'c_zip' => sprintf('%05d', 20000 + $i),
                'c_state' => $cityList[$i % count($cityList)],
                'c_country' => $countryIds[$country],
                'c_phone' => '+' . ($i % 6 + 1) . ' 55 000 ' . sprintf('%04d', 1000 + $i),
                'c_fax' => '',
                'int' => 'Export desk',
                'mail' => 'company' . sprintf('%02d', $i + 1) . '@example.com',
                'img' => '',
                'web' => 'https://example.com/company/' . sprintf('%02d', $i + 1),
                'c_regyr' => 2004 + ($i % 15),
                'about' => 'Independent wholesaler of ' . strtolower($this->categories[$i % 8]['name']) . '. Fictional profile seeded for the Ishto demo.',
                'c_noemp' => 5 + ($i % 40),
            );
        }

        DB::table('tbl_companydet')->insert($rows);
    }

    private function seedProducts($userIds, $categoryIds)
    {
        $categoryNames = array_keys($categoryIds);
        $templates = array(
            'Wholesale lot available for export. Minimum order %d units, lead time %d days from confirmed deposit.',
            'Sample-ready stock held in our warehouse. Ships in %d days, minimum order %d cartons.',
            'Export grade supply with full documentation. MOQ %d units, production lead time %d days.',
            'Regular production runs every month. Minimum order %d units and a %d day lead time.',
        );

        $rows = array();
        $start = new DateTime('2016-02-01 09:00:00');

        for ($i = 0; $i < 120; $i++) {
            $categoryName = $categoryNames[$i % count($categoryNames)];
            $category = $categoryIds[$categoryName];
            $subNames = array_keys($category['subs']);
            $subName = $subNames[intval($i / 8) % count($subNames)];
            $vocabulary = $this->categories[$i % count($this->categories)];

            $modifier = $vocabulary['mods'][($i * 5) % count($vocabulary['mods'])];
            $noun = $vocabulary['nouns'][($i * 7) % count($vocabulary['nouns'])];
            $name = $modifier . ' ' . $noun . ' - Lot ' . sprintf('%03d', 100 + $i);

            $template = $templates[$i % count($templates)];
            $description = sprintf($template, 50 + ($i * 10) % 450, 7 + ($i % 21));

            $imageCount = 3 + ($i % 3);
            $images = array();
            for ($image = 0; $image < $imageCount; $image++) {
                $variant = (($i * 3 + $image) % 60) + 1;
                $images[] = 'demo-product-' . sprintf('%02d', $variant) . '.png';
            }

            $created = clone $start;
            $created->modify('+' . ($i * 9) . ' days +' . ($i % 24) . ' hours');

            $row = array(
                'i_catid' => $category['id'],
                'i_subct' => $category['subs'][$subName],
                'i_name' => $name,
                'i_desc' => $description,
                'popularity' => 12 + ($i * 37) % 900,
                'i_userid' => $userIds[$i % 40],
                'i_crdate' => $created->format('Y-m-d H:i:s'),
                'i_status' => 1,
                'created_at' => $created->format('Y-m-d H:i:s'),
                'updated_at' => $created->format('Y-m-d H:i:s'),
            );

            for ($slot = 1; $slot <= 8; $slot++) {
                $row['img' . $slot] = isset($images[$slot - 1]) ? $images[$slot - 1] : null;
            }

            $rows[] = $row;
        }

        foreach (array_chunk($rows, 30) as $chunk) {
            DB::table('tbl_item')->insert($chunk);
        }
    }

    private function seedFollows($userIds)
    {
        $rows = array();
        $count = count($userIds);
        $start = new DateTime('2016-06-01 12:00:00');

        foreach ($userIds as $position => $fromId) {
            for ($step = 1; $step <= 2; $step++) {
                $toId = $userIds[($position + $step * 5) % $count];
                if ($toId == $fromId) {
                    continue;
                }

                $when = clone $start;
                $when->modify('+' . (count($rows) * 3) . ' days');

                $rows[] = array(
                    'frm_uid' => $fromId,
                    'to_uid' => $toId,
                    'cdate' => $when->format('Y-m-d H:i:s'),
                );

                if (count($rows) >= 60) {
                    break 2;
                }
            }
        }

        DB::table('tbl_follower')->insert($rows);
    }

    private function seedReviews($userIds)
    {
        $rows = array();
        $count = count($userIds);
        $start = new DateTime('2017-03-01 08:30:00');

        for ($i = 0; $i < 30; $i++) {
            $fromId = $userIds[$i % $count];
            $toId = $userIds[($i + 11) % $count];
            if ($toId == $fromId) {
                $toId = $userIds[($i + 12) % $count];
            }

            $quality = 3 + ($i % 3);
            $quantity = 2 + (($i * 2) % 4);
            $responsiveness = 3 + (($i + 1) % 3);

            $when = clone $start;
            $when->modify('+' . ($i * 11) . ' days');

            $rows[] = array(
                're_from' => $fromId,
                're_to' => $toId,
                're_text' => $this->reviewTexts[$i % count($this->reviewTexts)],
                're_quality' => $quality,
                're_quanity' => $quantity,
                're_resp' => $responsiveness,
                're_avg' => round(($quality + $quantity + $responsiveness) / 3, 1),
                're_date' => $when->format('Y-m-d H:i:s'),
                're_status' => 1,
            );
        }

        DB::table('tbl_review')->insert($rows);
    }

    private function seedForum($userIds)
    {
        $now = date('Y-m-d H:i:s');

        $categoryRows = array();
        foreach ($this->forumCategories as $slug => $name) {
            $categoryRows[] = array('slug' => $slug, 'name' => $name, 'created_at' => $now, 'updated_at' => $now);
        }
        DB::table('forum_categories')->insert($categoryRows);

        $tagRows = array();
        foreach ($this->forumTags as $slug => $name) {
            $tagRows[] = array('slug' => $slug, 'name' => $name, 'created_at' => $now, 'updated_at' => $now);
        }
        DB::table('forum_tags')->insert($tagRows);

        $categoryIds = DB::table('forum_categories')->lists('id');
        $tagIds = DB::table('forum_tags')->lists('id');

        $answers = array();
        $comments = array();
        $start = new DateTime('2017-01-15 09:00:00');

        foreach ($this->threads as $index => $thread) {
            $authorId = $userIds[($index * 3) % count($userIds)];
            $created = clone $start;
            $created->modify('+' . ($index * 17) . ' days +' . ($index % 9) . ' hours');

            $categoryList = array();
            foreach ($thread['categories'] as $position) {
                $categoryList[] = $categoryIds[$position - 1];
            }

            $tagList = array();
            foreach ($thread['tags'] as $position) {
                $tagList[] = $tagIds[$position - 1];
            }

            $discussionId = DB::table('forum_discussion')->insertGetId(array(
                'user_id' => $authorId,
                'slug' => $thread['slug'],
                'title' => $thread['title'],
                'category' => implode(',', $categoryList),
                'tags' => implode(',', $tagList),
                'description' => $thread['description'],
                'view' => 15 + ($index * 73) % 800,
                'created_at' => $created->format('Y-m-d H:i:s'),
                'updated_at' => $created->format('Y-m-d H:i:s'),
            ));

            $answerCount = 2 + ($index % 2);
            for ($answer = 0; $answer < $answerCount; $answer++) {
                $answerAuthor = $userIds[($index * 3 + 5 + $answer * 4) % count($userIds)];
                if ($answerAuthor == $authorId) {
                    $answerAuthor = $userIds[($index * 3 + 6 + $answer * 4) % count($userIds)];
                }

                $answered = clone $created;
                $answered->modify('+' . ($answer + 1) . ' days +' . (2 + $answer) . ' hours');

                $answers[] = array(
                    'user_id' => $answerAuthor,
                    'post_id' => $discussionId,
                    'text' => $this->answerTexts[($index + $answer) % count($this->answerTexts)],
                    'created_at' => $answered->format('Y-m-d H:i:s'),
                    'updated_at' => $answered->format('Y-m-d H:i:s'),
                );
            }

            $commentAuthor = $userIds[($index * 7 + 2) % count($userIds)];
            $commented = clone $created;
            $commented->modify('+2 days +5 hours');

            $comments[] = array(
                'user_id' => $commentAuthor,
                'post_id' => $discussionId,
                'step_id' => 0,
                'text' => 'Following this thread, we have the same question for our own orders.',
                'created_at' => $commented->format('Y-m-d H:i:s'),
                'updated_at' => $commented->format('Y-m-d H:i:s'),
            );
        }

        DB::table('discuss_answer')->insert($answers);
        DB::table('comments')->insert($comments);
    }

    private function seedChat()
    {
        $now = new DateTime('2018-05-04 10:00:00');
        $messages = array(
            array(1, 2, 'Do you have the carton samples ready?'),
            array(2, 1, 'Yes, sending them tomorrow morning.'),
            array(1, 2, 'Perfect, thank you.'),
            array(3, 5, 'What is your MOQ for the glass jars?'),
            array(5, 3, 'Two pallets, mixed sizes allowed.'),
            array(4, 8, 'Invoice received, arranging the deposit.'),
        );

        $rows = array();
        foreach ($messages as $offset => $message) {
            $sent = clone $now;
            $sent->modify('+' . ($offset * 20) . ' minutes');
            $rows[] = array(
                'sender' => $message[0],
                'reciever' => $message[1],
                'message' => $message[2],
                'c_date' => $sent->format('Y-m-d H:i:s'),
                'type' => 'text',
            );
        }
        DB::table('ishto_chat')->insert($rows);

        DB::table('tbl_chat_data')->insert(array(
            array(
                'Userid' => 1,
                'chat_file' => 'demo-chat-1.json',
                'chat_jsn' => json_encode(array(
                    array('from' => 1, 'to' => 2, 'message' => 'Do you have the carton samples ready?', 'time' => '2018-05-04 10:00:00'),
                    array('from' => 2, 'to' => 1, 'message' => 'Yes, sending them tomorrow morning.', 'time' => '2018-05-04 10:20:00'),
                )),
                'chatlst_jsn' => json_encode(array(array('id' => 2, 'name' => 'Demo Seller 2'))),
                'grplst_jsn' => json_encode(array()),
                'device_type' => 1,
            ),
            array(
                'Userid' => 3,
                'chat_file' => 'demo-chat-3.json',
                'chat_jsn' => json_encode(array(
                    array('from' => 3, 'to' => 5, 'message' => 'What is your MOQ for the glass jars?', 'time' => '2018-05-04 11:00:00'),
                    array('from' => 5, 'to' => 3, 'message' => 'Two pallets, mixed sizes allowed.', 'time' => '2018-05-04 11:12:00'),
                )),
                'chatlst_jsn' => json_encode(array(array('id' => 5, 'name' => 'Demo Seller 5'))),
                'grplst_jsn' => json_encode(array()),
                'device_type' => 1,
            ),
        ));
    }

    private function seedSupportTables()
    {
        foreach ($this->emailTemplates as $type => $value) {
            DB::table('email_templates')->insert(array('type' => $type, 'value' => $value));
        }

        DB::table('admin')->insert(array(
            'username' => self::ADMIN_USERNAME,
            'password' => md5(self::DEMO_PASSWORD),
            'email' => 'demo-admin@example.com',
            'image' => '',
            'status' => 1,
        ));

        DB::table('tbl_sitename')->insert(array(
            'Id' => 1,
            'Name' => 'Ishto Demo',
            'Site_title' => 'Ishto Demo - Wholesale Network',
            'Site_logo' => '',
            'Fevicon' => '',
        ));
    }

    private function note($message)
    {
        if ($this->command) {
            $this->command->info($message);
        }
    }
}
