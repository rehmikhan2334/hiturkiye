<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Demo content for the HiTürkiye website.
 * Later this can be replaced with database models (City, Provider, Event, Offer...).
 */
class SiteData
{
    /** Translate the given keys of an item into the current language (lang/{locale}.json). */
    protected static function tr(array $item, array $keys): array
    {
        foreach ($keys as $key) {
            if (! isset($item[$key])) {
                continue;
            }
            $item[$key] = is_array($item[$key])
                ? array_map(fn ($v) => __($v), $item[$key])
                : __($item[$key]);
        }

        return $item;
    }

    /** Build a live Unsplash image URL. */
    public static function img(string $id, int $w = 1200): string
    {
        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=80";
    }

    public static function categories(): Collection
    {
        return collect([
            ['slug' => 'hotels', 'name' => 'Hotels & Stays', 'icon' => 'ri-hotel-line', 'count' => 1240, 'image' => self::img('1566073771259-6a8506099945', 900), 'desc' => 'Boutique hotels, resorts and serviced apartments.'],
            ['slug' => 'tours', 'name' => 'Tours & Experiences', 'icon' => 'ri-map-2-line', 'count' => 860, 'image' => self::img('1469854523086-cc02fe5d8800', 900), 'desc' => 'Guided city tours, cruises and day trips.'],
            ['slug' => 'transfers', 'name' => 'Transfers & Drivers', 'icon' => 'ri-taxi-line', 'count' => 410, 'image' => self::img('1449965408869-eaa3f722e40d', 900), 'desc' => 'Airport pickups and private drivers.'],
            ['slug' => 'hospitals', 'name' => 'Hospitals & Clinics', 'icon' => 'ri-hospital-line', 'count' => 530, 'image' => self::img('1519494026892-80bbd2d6fd0d', 900), 'desc' => 'Accredited hospitals and specialist clinics.'],
            ['slug' => 'hair-transplant', 'name' => 'Hair Transplant', 'icon' => 'ri-user-smile-line', 'count' => 190, 'image' => self::img('1503951914875-452162b0f3f1', 900), 'desc' => 'Verified FUE & DHI hair clinics.'],
            ['slug' => 'legal', 'name' => 'Legal & Lawyers', 'icon' => 'ri-scales-3-line', 'count' => 275, 'image' => self::img('1589829545856-d10d557cf95f', 900), 'desc' => 'Residency, property and business lawyers.'],
            ['slug' => 'restaurants', 'name' => 'Restaurants & Cafés', 'icon' => 'ri-restaurant-2-line', 'count' => 3120, 'image' => self::img('1517248135467-4c7edcad34c4', 900), 'desc' => 'From street food to fine dining.'],
            ['slug' => 'real-estate', 'name' => 'Real Estate', 'icon' => 'ri-building-4-line', 'count' => 640, 'image' => self::img('1560518883-ce09059eeffa', 900), 'desc' => 'Buy, rent or invest with trusted agents.'],
        ])->map(fn ($x) => self::tr($x, ['name', 'desc']));
    }

    public static function category(?string $slug): ?array
    {
        return self::categories()->firstWhere('slug', $slug);
    }

    public static function cities(): Collection
    {
        return collect([
            [
                'slug' => 'istanbul', 'name' => 'Istanbul', 'region' => 'Marmara', 'tagline' => 'Where two continents meet',
                'image' => self::img('1524231757912-21f4fe3a7200', 1600),
                'gallery' => [self::img('1541432901042-2d8bd64b4a9b'), self::img('1527838832700-5059252407fa'), self::img('1544735716-392fe2489ffa')],
                'description' => 'Istanbul is Türkiye\'s beating heart — a city of palaces, bazaars, ferries and rooftop sunsets over the Bosphorus. Whether you are here for a weekend, a medical visit or to invest, Istanbul has a verified provider for it.',
                'providers' => 4820, 'best_time' => 'Apr – Jun, Sep – Nov', 'airport' => 'IST / SAW',
                'highlights' => ['Hagia Sophia & Blue Mosque', 'Bosphorus sunset cruise', 'Grand Bazaar shopping', 'Galata & Karaköy cafés'],
            ],
            [
                'slug' => 'antalya', 'name' => 'Antalya', 'region' => 'Mediterranean', 'tagline' => 'The turquoise coast',
                'image' => self::img('1589561454226-796a8aa89b05', 1600),
                'gallery' => [self::img('1571896349842-33c89424de2d'), self::img('1507525428034-b723cf961d3e'), self::img('1520250497591-112f2f40a3f4')],
                'description' => 'Golden beaches, all-inclusive resorts and an old town full of history. Antalya is Türkiye\'s favourite holiday destination — and a growing hub for medical travel.',
                'providers' => 2140, 'best_time' => 'May – Oct', 'airport' => 'AYT',
                'highlights' => ['Kaleiçi old town', 'Düden waterfalls', 'Konyaaltı beach', 'Luxury resorts in Belek'],
            ],
            [
                'slug' => 'trabzon', 'name' => 'Trabzon', 'region' => 'Black Sea', 'tagline' => 'Green highlands & sea',
                'image' => self::img('1506905925346-21bda4d32df4', 1600),
                'gallery' => [self::img('1501785888041-af3ef285b470'), self::img('1464822759023-fed622ff2c3b'), self::img('1470071459604-3b5ec3a7fe05')],
                'description' => 'Misty plateaus, Uzungöl lake and the cliffside Sumela Monastery. Trabzon is a favourite with families and nature lovers from across the Gulf.',
                'providers' => 860, 'best_time' => 'Jun – Sep', 'airport' => 'TZX',
                'highlights' => ['Uzungöl lake', 'Sumela Monastery', 'Ayder plateau', 'Black Sea cuisine'],
            ],
            [
                'slug' => 'cappadocia', 'name' => 'Cappadocia', 'region' => 'Central Anatolia', 'tagline' => 'Balloons at sunrise',
                'image' => self::img('1570939274717-7eda259b50ed', 1600),
                'gallery' => [self::img('1641128324972-af3212f0f6bd'), self::img('1533105079780-92b9be482077'), self::img('1518548419970-58e3b4079ab2')],
                'description' => 'Fairy chimneys, cave hotels and hundreds of hot-air balloons drifting over the valleys at dawn — Cappadocia is pure magic.',
                'providers' => 620, 'best_time' => 'Apr – Jun, Sep – Oct', 'airport' => 'NAV / ASR',
                'highlights' => ['Hot-air balloon ride', 'Göreme open-air museum', 'Cave hotel stays', 'Underground cities'],
            ],
            [
                'slug' => 'izmir', 'name' => 'Izmir', 'region' => 'Aegean', 'tagline' => 'Aegean breeze & ancient Ephesus',
                'image' => self::img('1559827260-dc66d52bef19', 1600),
                'gallery' => [self::img('1507525428034-b723cf961d3e'), self::img('1505228395891-9a51e7e86bf6'), self::img('1414235077428-338989a2e8c0')],
                'description' => 'A relaxed seaside city with a lively Kordon promenade, nearby Ephesus and the beaches of Çeşme and Alaçatı.',
                'providers' => 1380, 'best_time' => 'May – Oct', 'airport' => 'ADB',
                'highlights' => ['Ephesus ancient city', 'Alaçatı stone houses', 'Kordon promenade', 'Aegean seafood'],
            ],
            [
                'slug' => 'bursa', 'name' => 'Bursa', 'region' => 'Marmara', 'tagline' => 'Green Bursa & Uludağ',
                'image' => self::img('1551524559-8af4e6624178', 1600),
                'gallery' => [self::img('1464822759023-fed622ff2c3b'), self::img('1513694203232-719a280e022f'), self::img('1504674900247-0877df9cc836')],
                'description' => 'The first Ottoman capital, famous for silk, İskender kebab, thermal baths and skiing on Mount Uludağ.',
                'providers' => 940, 'best_time' => 'Dec – Mar (ski), Apr – Oct', 'airport' => 'YEI',
                'highlights' => ['Uludağ ski resort', 'Historic silk bazaar', 'Thermal spas', 'Original İskender kebab'],
            ],
            [
                'slug' => 'rize', 'name' => 'Rize', 'region' => 'Black Sea', 'tagline' => 'Tea gardens & waterfalls',
                'image' => self::img('1470071459604-3b5ec3a7fe05', 1600),
                'gallery' => [self::img('1501785888041-af3ef285b470'), self::img('1506905925346-21bda4d32df4'), self::img('1544787219-7f47ccb76574')],
                'description' => 'Endless green tea terraces, rafting rivers and the famous Ayder highlands. Rize is the quiet, fresh-air escape of Türkiye.',
                'providers' => 410, 'best_time' => 'Jun – Sep', 'airport' => 'RZV',
                'highlights' => ['Tea plantations', 'Fırtına valley rafting', 'Ayder hot springs', 'Zil Castle'],
            ],
            [
                'slug' => 'bodrum', 'name' => 'Bodrum', 'region' => 'Aegean', 'tagline' => 'White houses, blue nights',
                'image' => self::img('1520250497591-112f2f40a3f4', 1600),
                'gallery' => [self::img('1571896349842-33c89424de2d'), self::img('1566073771259-6a8506099945'), self::img('1507525428034-b723cf961d3e')],
                'description' => 'Marinas, beach clubs and boutique villas — Bodrum is the stylish summer capital of the Turkish Riviera.',
                'providers' => 780, 'best_time' => 'Jun – Sep', 'airport' => 'BJV',
                'highlights' => ['Bodrum Castle', 'Yacht & gulet trips', 'Yalıkavak marina', 'Beach clubs'],
            ],
        ])->map(fn ($x) => self::tr($x, ['name', 'region', 'tagline', 'description', 'best_time', 'highlights']));
    }

    public static function city(string $slug): ?array
    {
        return self::cities()->firstWhere('slug', $slug);
    }

    public static function providers(): Collection
    {
        return collect([
            ['slug' => 'bosphorus-pearl-hotel', 'name' => 'Bosphorus Pearl Hotel', 'category' => 'hotels', 'city' => 'istanbul', 'rating' => 4.9, 'reviews' => 1284, 'price' => '$$$', 'image' => self::img('1542314831-068cd1dbfeeb', 1000), 'tags' => ['Sea view', 'Spa', 'Halal breakfast'], 'languages' => ['English', 'Arabic', 'Turkish'], 'phone' => '+90 212 555 01 01', 'address' => 'Kuruçeşme Cd. 12, Beşiktaş, Istanbul', 'hours' => 'Open 24 hours', 'description' => 'A five-star waterfront hotel with Bosphorus-view suites, a rooftop restaurant and a full Turkish hammam.'],
            ['slug' => 'anatolia-smile-dental', 'name' => 'Anatolia Smile Dental Clinic', 'category' => 'hospitals', 'city' => 'antalya', 'rating' => 4.8, 'reviews' => 642, 'price' => '$$', 'image' => self::img('1576091160399-112ba8d25d1d', 1000), 'tags' => ['Implants', 'Veneers', 'Airport pickup'], 'languages' => ['English', 'Arabic', 'German'], 'phone' => '+90 242 555 22 10', 'address' => 'Lara Cd. 88, Muratpaşa, Antalya', 'hours' => 'Mon – Sat · 09:00 – 19:00', 'description' => 'Internationally accredited dental clinic with Arabic- and English-speaking dentists and all-inclusive treatment packages.'],
            ['slug' => 'istanbul-hair-institute', 'name' => 'Istanbul Hair Institute', 'category' => 'hair-transplant', 'city' => 'istanbul', 'rating' => 4.9, 'reviews' => 2310, 'price' => '$$', 'image' => self::img('1503951914875-452162b0f3f1', 1000), 'tags' => ['FUE', 'DHI', 'Hotel included'], 'languages' => ['English', 'Arabic', 'French'], 'phone' => '+90 212 555 34 56', 'address' => 'Şişli Plaza, Kat 6, Şişli, Istanbul', 'hours' => 'Every day · 08:00 – 20:00', 'description' => 'Specialist FUE & DHI hair transplant clinic with VIP packages including hotel, transfers and translator.'],
            ['slug' => 'cappadocia-sky-balloons', 'name' => 'Cappadocia Sky Balloons', 'category' => 'tours', 'city' => 'cappadocia', 'rating' => 5.0, 'reviews' => 978, 'price' => '$$$', 'image' => self::img('1641128324972-af3212f0f6bd', 1000), 'tags' => ['Sunrise flight', 'Hotel pickup', 'Champagne toast'], 'languages' => ['English', 'Turkish', 'Russian'], 'phone' => '+90 384 555 77 00', 'address' => 'Göreme Kasabası, Nevşehir', 'hours' => 'Daily flights at sunrise', 'description' => 'Licensed balloon operator with experienced pilots, small baskets and unforgettable sunrise flights over the valleys.'],
            ['slug' => 'vip-istanbul-transfer', 'name' => 'VIP Istanbul Transfer', 'category' => 'transfers', 'city' => 'istanbul', 'rating' => 4.8, 'reviews' => 1530, 'price' => '$$', 'image' => self::img('1494976388531-d1058494cdd8', 1000), 'tags' => ['Mercedes Vito', '24/7', 'Meet & greet'], 'languages' => ['English', 'Arabic'], 'phone' => '+90 532 555 10 20', 'address' => 'Istanbul Airport, Arnavutköy', 'hours' => 'Open 24 hours', 'description' => 'Private airport transfers and full-day drivers in luxury vans, with child seats and Wi-Fi on board.'],
            ['slug' => 'yildiz-law-partners', 'name' => 'Yıldız Law Partners', 'category' => 'legal', 'city' => 'istanbul', 'rating' => 4.7, 'reviews' => 312, 'price' => '$$$', 'image' => self::img('1505664194779-8beaceb93744', 1000), 'tags' => ['Residency', 'Citizenship', 'Property law'], 'languages' => ['English', 'Arabic', 'Turkish'], 'phone' => '+90 212 555 66 77', 'address' => 'Levent, Büyükdere Cd. 185, Istanbul', 'hours' => 'Mon – Fri · 09:00 – 18:00', 'description' => 'Law firm helping foreigners with residency permits, citizenship by investment and safe property purchases.'],
            ['slug' => 'aegean-homes', 'name' => 'Aegean Homes Real Estate', 'category' => 'real-estate', 'city' => 'izmir', 'rating' => 4.8, 'reviews' => 204, 'price' => '$$$', 'image' => self::img('1512917774080-9991f1c4c750', 1000), 'tags' => ['Sea-view villas', 'Investment', 'Title deed help'], 'languages' => ['English', 'Russian', 'Turkish'], 'phone' => '+90 232 555 40 40', 'address' => 'Alsancak, Kıbrıs Şehitleri Cd. 40, Izmir', 'hours' => 'Mon – Sat · 10:00 – 19:00', 'description' => 'Trusted agency for apartments and villas on the Aegean coast, from first viewing to title deed.'],
            ['slug' => '107-toast-burger', 'name' => '107 TOAST & BURGER', 'category' => 'restaurants', 'city' => 'trabzon', 'rating' => 5.0, 'reviews' => 58, 'price' => '$', 'image' => self::img('1568901346375-23c9450c58cd', 1000), 'tags' => ['Burgers', 'Family friendly', 'Halal'], 'languages' => ['Turkish', 'English'], 'phone' => '+90 462 555 01 07', 'address' => 'Ortahisar, Trabzon', 'hours' => 'Every day · 11:00 – 23:00', 'description' => 'Much-loved local spot for smash burgers and Turkish-style toast, a favourite of families in Trabzon.'],
            ['slug' => 'kunefeballs', 'name' => "KunefeBall's", 'category' => 'restaurants', 'city' => 'trabzon', 'rating' => 5.0, 'reviews' => 85, 'price' => '$', 'image' => self::img('1551024601-bec78aea704b', 1000), 'tags' => ['Dessert', 'Künefe', 'Take-away'], 'languages' => ['Turkish', 'Arabic'], 'phone' => '+90 462 555 33 44', 'address' => 'Uzun Sokak, Ortahisar, Trabzon', 'hours' => 'Every day · 12:00 – 00:00', 'description' => 'Bite-size künefe balls filled with melted cheese and pistachio — the sweetest stop in town.'],
            ['slug' => 'kosem-lokantasi', 'name' => 'Köşem Lokantası', 'category' => 'restaurants', 'city' => 'trabzon', 'rating' => 5.0, 'reviews' => 10, 'price' => '$', 'image' => self::img('1504674900247-0877df9cc836', 1000), 'tags' => ['Home cooking', 'Black Sea dishes'], 'languages' => ['Turkish'], 'phone' => '+90 462 555 12 12', 'address' => 'Ortahisar, Trabzon', 'hours' => 'Mon – Sat · 07:00 – 17:00', 'description' => 'Traditional lokanta serving daily home-style Black Sea dishes, fresh every morning.'],
            ['slug' => 'saray-pilavcisi-trabzon', 'name' => 'Saray Pilavcısı Trabzon', 'category' => 'restaurants', 'city' => 'trabzon', 'rating' => 5.0, 'reviews' => 23, 'price' => '$', 'image' => self::img('1512058564366-18510be2db19', 1000), 'tags' => ['Pilaf', 'Quick bite'], 'languages' => ['Turkish'], 'phone' => '+90 462 555 45 45', 'address' => 'Ortahisar, Trabzon', 'hours' => 'Every day · 08:00 – 20:00', 'description' => 'Famous for its buttery chickpea pilaf and chicken — simple, fast and delicious.'],
            ['slug' => 'nuray-hanim-ev-tatlilari', 'name' => 'Nuray Hanım Ev Tatlıları', 'category' => 'restaurants', 'city' => 'trabzon', 'rating' => 5.0, 'reviews' => 2, 'price' => '$', 'image' => self::img('1488477181946-6428a0291777', 1000), 'tags' => ['Homemade desserts', 'Baklava'], 'languages' => ['Turkish'], 'phone' => '+90 462 555 78 78', 'address' => 'Ortahisar, Trabzon', 'hours' => 'Every day · 09:00 – 21:00', 'description' => 'Homemade Turkish desserts and baklava prepared fresh every day by Nuray Hanım herself.'],
        ])->map(fn ($x) => self::tr($x, ['tags', 'languages', 'hours', 'description']));
    }

    public static function provider(string $slug): ?array
    {
        return self::providers()->firstWhere('slug', $slug);
    }

    public static function events(): Collection
    {
        return collect([
            ['slug' => 'istanbul-jazz-festival', 'title' => 'Istanbul Jazz Festival', 'city' => 'istanbul', 'type' => 'Music', 'date' => '2027-07-02', 'venue' => 'Harbiye Open-Air Theatre', 'price' => 'From ₺850', 'image' => self::img('1514525253161-7a46d19cd819', 1000), 'description' => 'Two weeks of world-class jazz across Istanbul\'s most iconic open-air venues.'],
            ['slug' => 'cappadocia-balloon-festival', 'title' => 'Cappadocia Balloon Festival', 'city' => 'cappadocia', 'type' => 'Festival', 'date' => '2027-06-18', 'venue' => 'Göreme Valley', 'price' => 'Free entry', 'image' => self::img('1533105079780-92b9be482077', 1000), 'description' => 'Hundreds of colourful balloons, night glow shows, live music and local food.'],
            ['slug' => 'antalya-food-week', 'title' => 'Antalya Gastronomy Week', 'city' => 'antalya', 'type' => 'Food', 'date' => '2027-05-09', 'venue' => 'Kaleiçi Marina', 'price' => 'From ₺300', 'image' => self::img('1414235077428-338989a2e8c0', 1000), 'description' => 'Chef tables, street-food stalls and Mediterranean cooking workshops by the sea.'],
            ['slug' => 'istanbul-health-expo', 'title' => 'Istanbul Health Tourism Expo', 'city' => 'istanbul', 'type' => 'Business', 'date' => '2027-03-21', 'venue' => 'Istanbul Congress Center', 'price' => 'Free registration', 'image' => self::img('1540575467063-178a50c2df87', 1000), 'description' => 'Meet accredited hospitals, clinics and facilitators shaping medical travel in Türkiye.'],
            ['slug' => 'izmir-international-fair', 'title' => 'Izmir International Fair', 'city' => 'izmir', 'type' => 'Festival', 'date' => '2027-09-03', 'venue' => 'Kültürpark', 'price' => 'From ₺100', 'image' => self::img('1492684223066-81342ee5ff30', 1000), 'description' => 'One of the oldest fairs in the region with concerts, exhibitions and late-night fun.'],
            ['slug' => 'trabzon-highland-fest', 'title' => 'Black Sea Highland Festival', 'city' => 'trabzon', 'type' => 'Culture', 'date' => '2027-07-16', 'venue' => 'Uzungöl Plateau', 'price' => 'Free entry', 'image' => self::img('1501281668745-f7f57925c3b4', 1000), 'description' => 'Traditional horon dancing, kemençe music and highland food under the open sky.'],
        ])->map(fn ($x) => self::tr($x, ['title', 'type', 'description', 'price']));
    }

    public static function event(string $slug): ?array
    {
        return self::events()->firstWhere('slug', $slug);
    }

    public static function offers(): Collection
    {
        return collect([
            ['title' => 'Bosphorus suite + breakfast for two', 'provider' => 'bosphorus-pearl-hotel', 'discount' => 30, 'old' => '$320', 'new' => '$224', 'ends' => '2026-12-31', 'image' => self::img('1571896349842-33c89424de2d', 1000)],
            ['title' => 'Full dental check-up & cleaning', 'provider' => 'anatolia-smile-dental', 'discount' => 50, 'old' => '$120', 'new' => '$60', 'ends' => '2027-01-15', 'image' => self::img('1588776814546-1ffcf47267a5', 1000)],
            ['title' => 'DHI package with 3-night hotel', 'provider' => 'istanbul-hair-institute', 'discount' => 20, 'old' => '$2,400', 'new' => '$1,920', 'ends' => '2027-02-01', 'image' => self::img('1622287162716-f311baa1a2b8', 1000)],
            ['title' => 'Sunrise balloon flight + transfer', 'provider' => 'cappadocia-sky-balloons', 'discount' => 15, 'old' => '$280', 'new' => '$238', 'ends' => '2027-01-20', 'image' => self::img('1570939274717-7eda259b50ed', 1000)],
            ['title' => 'Airport → hotel VIP transfer', 'provider' => 'vip-istanbul-transfer', 'discount' => 25, 'old' => '$80', 'new' => '$60', 'ends' => '2026-12-25', 'image' => self::img('1449965408869-eaa3f722e40d', 1000)],
            ['title' => 'Free legal consultation for property buyers', 'provider' => 'yildiz-law-partners', 'discount' => 100, 'old' => '$150', 'new' => 'Free', 'ends' => '2027-03-01', 'image' => self::img('1589829545856-d10d557cf95f', 1000)],
        ])->map(fn ($x) => self::tr($x, ['title', 'new']));
    }

    public static function interests(): array
    {
        return array_map(fn ($x) => self::tr($x, ['name']), [
            ['name' => 'Family', 'icon' => 'ri-parent-line', 'image' => self::img('1511895426328-dc8714191300', 700)],
            ['name' => 'Nature', 'icon' => 'ri-leaf-line', 'image' => self::img('1501785888041-af3ef285b470', 700)],
            ['name' => 'Food', 'icon' => 'ri-cake-3-line', 'image' => self::img('1504674900247-0877df9cc836', 700)],
            ['name' => 'Medical travel', 'icon' => 'ri-heart-pulse-line', 'image' => self::img('1576091160399-112ba8d25d1d', 700)],
            ['name' => 'Investment', 'icon' => 'ri-line-chart-line', 'image' => self::img('1460925895917-afdab827c52f', 700)],
            ['name' => 'Luxury', 'icon' => 'ri-vip-crown-line', 'image' => self::img('1571896349842-33c89424de2d', 700)],
            ['name' => 'Romantic', 'icon' => 'ri-hearts-line', 'image' => self::img('1516589178581-6cd7833ae3b2', 700)],
            ['name' => 'Shopping', 'icon' => 'ri-shopping-bag-3-line', 'image' => self::img('1441986300917-64674bd600d8', 700)],
        ]);
    }

    public static function testimonials(): array
    {
        return array_map(fn ($x) => self::tr($x, ['text', 'from']), [
            ['name' => 'Ahmed Al-Mansouri', 'from' => 'Dubai, UAE', 'avatar' => self::img('1507003211169-0a1dd7228f2d', 200), 'text' => 'We planned our whole family trip to Trabzon through HiTürkiye. The hotel, the driver and even the restaurants were exactly as promised.'],
            ['name' => 'Sarah Johnson', 'from' => 'London, UK', 'avatar' => self::img('1494790108377-be9c29b29330', 200), 'text' => 'I needed an English-speaking dentist in Antalya. Within minutes I had three verified clinics to compare. Brilliant service.'],
            ['name' => 'Omar Haddad', 'from' => 'Amman, Jordan', 'avatar' => self::img('1500648767791-00dcc994a43e', 200), 'text' => 'Buying an apartment abroad felt scary. HiTürkiye connected me with a lawyer and an agent who handled everything properly.'],
        ]);
    }

    public static function faqs(): array
    {
        return array_map(fn ($x) => self::tr($x, ['q', 'a']), [
            ['q' => 'What is HiTürkiye?', 'a' => 'HiTürkiye is a national platform that connects visitors, residents and investors with verified businesses across Türkiye — from hotels and tours to clinics, lawyers and real-estate agents.'],
            ['q' => 'How are providers verified?', 'a' => 'Every provider is checked for a valid trade licence, real address, active phone line and genuine customer reviews before receiving the Verified badge.'],
            ['q' => 'Is HiTürkiye free to use?', 'a' => 'Yes. Searching, comparing and contacting providers is completely free for visitors. Businesses can join with a free or premium listing.'],
            ['q' => 'Which languages are supported?', 'a' => 'The platform is available in English, Arabic, Turkish, French, Spanish and Russian, and many providers speak several languages.'],
            ['q' => 'Can I book directly through the website?', 'a' => 'You can send an enquiry or request a quote directly to any provider. Online booking for selected hotels and tours is coming soon.'],
            ['q' => 'How do I list my business?', 'a' => 'Create a free business account, add your details and documents, and our team will verify your listing within 48 hours.'],
        ]);
    }
}
