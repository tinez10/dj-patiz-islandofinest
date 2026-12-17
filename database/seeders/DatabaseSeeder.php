<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\DeliveryZone;
use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\Mix;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedAdmin();
        $this->seedEvents();
        $this->seedMixes();
        $this->seedGallery();
        $this->seedProducts();
        $this->seedServices();
        $this->seedTestimonials();
        $this->seedInbox();
        $this->seedDeliveryZones();
    }

    private function seedAdmin(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@djpatiz.test'],
            [
                'name' => 'DJ Patiz',
                'email_verified_at' => now(),
                'password' => 'password',
            ],
        );

        $admin->forceFill(['is_admin' => true])->save();
    }

    private function seedEvents(): void
    {
        $events = [
            [
                'title' => 'Islandoz Finest Live: Nairobi',
                'slug' => 'Islandoz-finest-live-nairobi',
                'description' => 'The flagship night. DJ Patiz runs through three hours of roots reggae, dancehall, dub and lovers rock with special guest selectors, a live horn section and a surprise dubplate moment. Expect a full-room singalong and zero empty seats.',
                'venue' => 'The Alchemist',
                'city' => 'Westlands, Nairobi',
                'starts_at' => Carbon::parse('2026-12-19 20:00'),
                'ends_at' => Carbon::parse('2026-12-20 03:00'),
                'poster_image' => '/images/gallery-1.jpg',
                'ticket_price' => 2500,
                'ticket_url' => 'https://www.instagram.com/',
                'is_featured' => true,
            ],
            [
                'title' => 'Reggae Sunset Rooftop',
                'slug' => 'reggae-sunset-rooftop',
                'description' => 'Golden hour grooves above the city. A rooftop session built for sundowners, slow roots reggae, lovers rock and dub as the Nairobi skyline lights up.',
                'venue' => 'Skylux Rooftop',
                'city' => 'Upper Hill, Nairobi',
                'starts_at' => Carbon::parse('2026-12-26 16:00'),
                'ends_at' => Carbon::parse('2026-12-26 23:30'),
                'poster_image' => '/images/gallery-3.jpg',
                'ticket_price' => 2000,
                'ticket_url' => null,
                'is_featured' => true,
            ],
            [
                'title' => "New Year's Eve Takeover",
                'slug' => 'new-years-eve-takeover',
                'description' => 'Counting down to 2027 the only way we know how. A six-hour reggae marathon through roots, dancehall and dub, a live drummer, a confetti drop at midnight and the biggest dancefloor of the year at Kiza Lounge.',
                'venue' => 'Kiza Lounge',
                'city' => 'Kilimani, Nairobi',
                'starts_at' => Carbon::parse('2026-12-31 19:00'),
                'ends_at' => Carbon::parse('2027-01-01 04:00'),
                'poster_image' => '/images/gallery-5.jpg',
                'ticket_price' => 3500,
                'ticket_url' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Reggae Sunday Sessions',
                'slug' => 'reggae-sunday-sessions',
                'description' => 'Deep bass, low lights and long drinks. A relaxed Sunday afternoon session dedicated to roots reggae, lovers rock and the smoothest dub selections.',
                'venue' => 'Moja Tu Garden',
                'city' => 'Karen, Nairobi',
                'starts_at' => Carbon::parse('2027-01-10 15:00'),
                'ends_at' => Carbon::parse('2027-01-10 22:00'),
                'poster_image' => '/images/gallery-2.jpg',
                'ticket_price' => 1500,
                'ticket_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Isiolo Homecoming Party',
                'slug' => 'isiolo-homecoming-party',
                'description' => 'Back to where it all started. DJ Patiz headlines a homecoming celebration in Isiolo with a full local support lineup, street food, roots reggae selections and a sunrise closing set.',
                'venue' => 'Bomen Hotel Grounds',
                'city' => 'Isiolo',
                'starts_at' => Carbon::parse('2027-01-24 18:00'),
                'ends_at' => Carbon::parse('2027-01-25 02:00'),
                'poster_image' => '/images/gallery-6.jpg',
                'ticket_price' => 1000,
                'ticket_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Campus Invasion: Thika',
                'slug' => 'campus-invasion-thika',
                'description' => 'The campus tour rolls into Thika. Dancehall, roots reggae and the freshest Kenyan releases, with student DJs opening the night.',
                'venue' => 'Blue Hut Gardens',
                'city' => 'Thika',
                'starts_at' => Carbon::parse('2027-02-07 18:00'),
                'ends_at' => Carbon::parse('2027-02-07 23:59'),
                'poster_image' => '/images/gallery-4.jpg',
                'ticket_price' => 800,
                'ticket_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Blankets & Wine Warm-Up',
                'slug' => 'blankets-and-wine-warm-up',
                'description' => 'A sundowner warm-up set for the Blankets & Wine crowd — soul, easy lovers rock and warm roots reggae before the headline act.',
                'venue' => 'Laurel Park',
                'city' => 'Nairobi',
                'starts_at' => Carbon::parse('2026-11-22 14:00'),
                'ends_at' => Carbon::parse('2026-11-22 20:00'),
                'poster_image' => '/images/gallery-3.jpg',
                'ticket_price' => 2500,
                'ticket_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Patiz & Friends: Coast Edition',
                'slug' => 'patiz-and-friends-coast-edition',
                'description' => 'A beachfront back-to-back session in Diani with three guest selectors, sunset roots sets and an after-dark dancefloor by the ocean.',
                'venue' => 'Nomad Beach Bar',
                'city' => 'Diani',
                'starts_at' => Carbon::parse('2026-10-18 15:00'),
                'ends_at' => Carbon::parse('2026-10-19 01:00'),
                'poster_image' => '/images/gallery-6.jpg',
                'ticket_price' => 2000,
                'ticket_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'Nairobi Cocktail Week Closing',
                'slug' => 'nairobi-cocktail-week-closing',
                'description' => 'Closing night of Nairobi Cocktail Week — smooth dub, lovers rock, rare grooves and a cocktail bar takeover.',
                'venue' => 'The View',
                'city' => 'Nairobi',
                'starts_at' => Carbon::parse('2026-09-27 18:00'),
                'ends_at' => Carbon::parse('2026-09-28 00:00'),
                'poster_image' => '/images/gallery-5.jpg',
                'ticket_price' => null,
                'ticket_url' => null,
                'is_featured' => false,
            ],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(['slug' => $event['slug']], $event);
        }
    }

    private function seedMixes(): void
    {
        $mixes = [
            [
                'title' => 'Islandoz Finest Vol. 12 — Reggae Heat',
                'slug' => 'Islandoz-finest-vol-12-reggae-heat',
                'type' => 'audio',
                'genre' => 'Roots Reggae',
                'year' => 2026,
                'description' => 'Twelve tracks of pure roots reggae pressure, blended for the dancefloor.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'duration' => '58:24',
                'plays_count' => 12400,
                'is_featured' => true,
                'released_at' => '2026-11-30',
            ],
            [
                'title' => 'Lovers Rock Sundown Session',
                'slug' => 'lovers-rock-sundown-session',
                'type' => 'audio',
                'genre' => 'Lovers Rock',
                'year' => 2026,
                'description' => 'Slow burns and smooth harmonies, recorded live at golden hour.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'duration' => '46:12',
                'plays_count' => 8900,
                'is_featured' => true,
                'released_at' => '2026-10-12',
            ],
            [
                'title' => 'Dancehall Takeover',
                'slug' => 'dancehall-takeover',
                'type' => 'audio',
                'genre' => 'Dancehall',
                'year' => 2026,
                'description' => 'The loudest riddims of the year, mixed fast and rude.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'duration' => '38:07',
                'plays_count' => 6400,
                'is_featured' => true,
                'released_at' => '2026-08-04',
            ],
            [
                'title' => 'The Wedding Reel — Clean Cuts',
                'slug' => 'the-wedding-reel-clean-cuts',
                'type' => 'audio',
                'genre' => 'Lovers Rock',
                'year' => 2025,
                'description' => 'A family-friendly selection of lovers rock, roots and soul for receptions, dinners and first dances.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
                'duration' => '52:39',
                'plays_count' => 5200,
                'is_featured' => false,
                'released_at' => '2025-12-02',
            ],
            [
                'title' => 'Dub Excursion',
                'slug' => 'dub-excursion',
                'type' => 'audio',
                'genre' => 'Dub',
                'year' => 2025,
                'description' => 'Deep bass, echo chambers and heavy delays for long drives.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
                'duration' => '41:55',
                'plays_count' => 4300,
                'is_featured' => false,
                'released_at' => '2025-07-19',
            ],
            [
                'title' => 'Dancehall Riddim Riot',
                'slug' => 'dancehall-riddim-riot',
                'type' => 'audio',
                'genre' => 'Dancehall',
                'year' => 2024,
                'description' => 'Hard-hitting dancehall riddims and reggae-dancehall hybrids.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3',
                'duration' => '36:48',
                'plays_count' => 3800,
                'is_featured' => false,
                'released_at' => '2024-11-08',
            ],
            [
                'title' => 'Old School Reggae Gold',
                'slug' => 'old-school-reggae-gold',
                'type' => 'audio',
                'genre' => 'Old School',
                'year' => 2024,
                'description' => 'A love letter to the golden era of reggae radio and sound-system nights.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-7.mp3',
                'duration' => '61:03',
                'plays_count' => 7100,
                'is_featured' => false,
                'released_at' => '2024-06-15',
            ],
            [
                'title' => 'Christmas Party Starter',
                'slug' => 'christmas-party-starter',
                'type' => 'audio',
                'genre' => 'Ska',
                'year' => 2023,
                'description' => 'Reggae, ska and lovers rock to get the family party moving.',
                'media_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3',
                'duration' => '44:20',
                'plays_count' => 2900,
                'is_featured' => false,
                'released_at' => '2023-12-20',
            ],
            [
                'title' => 'Live at The Alchemist — Full Set',
                'slug' => 'live-at-the-alchemist-full-set',
                'type' => 'video',
                'genre' => 'Roots Reggae',
                'year' => 2026,
                'description' => 'Three hours condensed into a visual highlight reel from a sold-out Nairobi night.',
                'media_url' => 'https://www.youtube.com/results?search_query=DJ+Patiz+live+set',
                'cover_image' => '/images/gallery-4.jpg',
                'duration' => '12:41',
                'plays_count' => 18400,
                'is_featured' => true,
                'released_at' => '2026-09-14',
            ],
            [
                'title' => 'Reggae Rooftop Mix',
                'slug' => 'reggae-rooftop-mix',
                'type' => 'video',
                'genre' => 'Roots Reggae',
                'year' => 2026,
                'description' => 'Sunset rooftop session, shot in one take above the Nairobi skyline.',
                'media_url' => 'https://www.youtube.com/results?search_query=reggae+rooftop+dj+set',
                'cover_image' => '/images/gallery-3.jpg',
                'duration' => '08:52',
                'plays_count' => 9200,
                'is_featured' => true,
                'released_at' => '2026-06-30',
            ],
            [
                'title' => 'Wedding Highlight Reel',
                'slug' => 'wedding-highlight-reel',
                'type' => 'video',
                'genre' => 'Lovers Rock',
                'year' => 2025,
                'description' => 'From the first dance to the last song, a look at a full wedding takeover.',
                'media_url' => 'https://www.youtube.com/results?search_query=wedding+dj+highlight+reel',
                'cover_image' => '/images/gallery-5.jpg',
                'duration' => '05:18',
                'plays_count' => 4600,
                'is_featured' => false,
                'released_at' => '2025-10-05',
            ],
            [
                'title' => 'Isiolo Homecoming Aftermovie',
                'slug' => 'isiolo-homecoming-aftermovie',
                'type' => 'video',
                'genre' => 'Dancehall',
                'year' => 2025,
                'description' => 'A homecoming to remember — crowds, colour and a sunrise closing set.',
                'media_url' => 'https://www.youtube.com/results?search_query=isiolo+party+aftermovie',
                'cover_image' => '/images/gallery-1.jpg',
                'duration' => '07:03',
                'plays_count' => 6100,
                'is_featured' => false,
                'released_at' => '2025-02-11',
            ],
        ];

        foreach ($mixes as $mix) {
            Mix::query()->updateOrCreate(['slug' => $mix['slug']], $mix);
        }
    }

    private function seedGallery(): void
    {
        $images = [
            ['title' => 'Sold Out at The Alchemist', 'image_path' => '/images/gallery-1.jpg', 'category' => 'Live Sets', 'sort_order' => 1, 'is_featured' => true],
            ['title' => 'Hands on the Mixer', 'image_path' => '/images/gallery-2.jpg', 'category' => 'Behind the Decks', 'sort_order' => 2, 'is_featured' => true],
            ['title' => 'Golden Hour Rooftop', 'image_path' => '/images/gallery-3.jpg', 'category' => 'Rooftop Sessions', 'sort_order' => 3, 'is_featured' => true],
            ['title' => 'Main Stage Energy', 'image_path' => '/images/gallery-4.jpg', 'category' => 'Festivals', 'sort_order' => 4, 'is_featured' => true],
            ['title' => 'Afterparty at Kiza', 'image_path' => '/images/gallery-5.jpg', 'category' => 'Afterparty', 'sort_order' => 5, 'is_featured' => true],
            ['title' => 'Crowd Control', 'image_path' => '/images/gallery-6.jpg', 'category' => 'Live Sets', 'sort_order' => 6, 'is_featured' => true],
        ];

        foreach ($images as $image) {
            GalleryImage::query()->updateOrCreate(['image_path' => $image['image_path']], $image);
        }
    }

    private function seedProducts(): void
    {
        $products = [
            [
                'name' => 'Islandoz Finest Heavyweight Tee',
                'slug' => 'Islandoz-finest-heavyweight-tee',
                'description' => 'A boxy, heavyweight cotton tee with the Islandoz Finest crest embroidered on the chest. Built for the dancefloor and everything after.',
                'price' => 2500,
                'image' => '/images/product-tee.jpg',
                'category' => 'Apparel',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Midnight Takeover Hoodie',
                'slug' => 'midnight-takeover-hoodie',
                'description' => 'Heavy fleece hoodie in midnight black with a tonal amber print. Oversized fit, brushed interior, made for cold after-parties.',
                'price' => 4500,
                'image' => '/images/product-hoodie.jpg',
                'category' => 'Apparel',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Finest Snapback',
                'slug' => 'finest-snapback',
                'description' => 'Structured six-panel snapback with the Islandoz Finest mark in amber embroidery. One size, adjustable.',
                'price' => 1800,
                'image' => '/images/product-cap.jpg',
                'category' => 'Accessories',
                'sizes' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Islandoz Canvas Tote',
                'slug' => 'Islandoz-canvas-tote',
                'description' => 'Sturdy heavyweight canvas tote for records, cables and city errands. Screen-printed crest on both sides.',
                'price' => 1500,
                'image' => '/images/product-tote.jpg',
                'category' => 'Accessories',
                'sizes' => null,
                'is_featured' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(['slug' => $product['slug']], $product);
        }
    }

    private function seedServices(): void
    {
        $services = [
            [
                'title' => 'Club & Nightlife Sets',
                'slug' => 'club-and-nightlife-sets',
                'description' => 'High-energy headline sets for clubs, lounges and themed nights, built around your crowd and your room.',
                'icon' => 'disc',
                'starting_price' => 35000,
                'features' => ['2–5 hour headline set', 'Opening & closing DJ coordination', 'Custom genre direction', 'Pioneer CDJ setup'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Weddings & Private Events',
                'slug' => 'weddings-and-private-events',
                'description' => 'From the first dance to the last song, a polished, family-friendly soundtrack with MC duties included.',
                'icon' => 'heart',
                'starting_price' => 60000,
                'features' => ['Full-day coverage', 'Ceremony & reception sound', 'MC and announcements', 'Clean-cut family playlist'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Corporate & Brand Activations',
                'slug' => 'corporate-and-brand-activations',
                'description' => 'Premium entertainment for launches, product drops and company celebrations, tailored to your brand.',
                'icon' => 'briefcase',
                'starting_price' => 45000,
                'features' => ['Brand-aligned soundtrack', 'Professional MC', 'Guest DJ management', 'On-site sound check'],
                'sort_order' => 3,
            ],
            [
                'title' => 'MC & Event Hosting',
                'slug' => 'mc-and-event-hosting',
                'description' => 'Confident hosting that keeps the programme moving and the energy high, from awards nights to weddings.',
                'icon' => 'mic',
                'starting_price' => 25000,
                'features' => ['Bilingual hosting (English & Swahili)', 'Scripted programme flow', 'Awards & announcements', 'Crowd engagement'],
                'sort_order' => 4,
            ],
            [
                'title' => 'Sound, Lighting & Production',
                'slug' => 'sound-lighting-and-production',
                'description' => 'Full technical production: line array sound, wireless mics, intelligent lighting and an engineer on site.',
                'icon' => 'light',
                'starting_price' => 80000,
                'features' => ['Line array PA system', 'Wireless microphones', 'Intelligent lighting rig', 'Dedicated sound engineer'],
                'sort_order' => 5,
            ],
            [
                'title' => 'Radio, Podcasts & Studio Mixes',
                'slug' => 'radio-podcasts-and-studio-mixes',
                'description' => 'Broadcast-ready guest mixes, podcast scores and branded audio for stations and online platforms.',
                'icon' => 'radio',
                'starting_price' => 15000,
                'features' => ['Broadcast-quality mixdowns', 'Voice-over integration', 'Branded guest mix', '48-hour turnaround'],
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Wanjiru & Brian',
                'role' => 'Wedding, Karen',
                'quote' => 'Patiz read the room perfectly from the first dance to the very last song. Our guests are still talking about the playlist months later.',
                'rating' => 5,
            ],
            [
                'name' => 'Kevin Mutua',
                'role' => 'Events Lead, Savannah Brands',
                'quote' => 'Professional, punctual and unreal on the decks. He handled a 600-person brand activation without a single hiccup.',
                'rating' => 5,
            ],
            [
                'name' => 'Aisha Noor',
                'role' => 'Manager, Kiza Lounge',
                'quote' => 'The dancefloor never empties when Patiz is on. He is our first call for big weekends and holiday takeovers.',
                'rating' => 5,
            ],
            [
                'name' => 'DJ Kace',
                'role' => 'Guest selector',
                'quote' => 'A proper selector. Clean blends, bold transitions and a genuine love for the music — always a pleasure to play alongside.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }

    private function seedInbox(): void
    {
        $bookings = [
            [
                'name' => 'Njeri Kamau',
                'email' => 'njeri.kamau@example.com',
                'phone' => '0705 407 130',
                'event_type' => 'Wedding Reception',
                'event_date' => '2027-02-20',
                'venue' => 'The Windsor Golf Hotel',
                'city' => 'Nairobi',
                'guests' => 250,
                'budget' => 80000,
                'message' => 'We would love a clean, family-friendly set with a lovers rock hour after dinner.',
                'status' => 'pending',
            ],
            [
                'name' => 'Brian Otieno',
                'email' => 'brian.otieno@example.com',
                'phone' => '+254 723 456 789',
                'event_type' => 'Corporate Event',
                'event_date' => '2027-01-30',
                'venue' => 'Radisson Blu',
                'city' => 'Nairobi',
                'guests' => 400,
                'budget' => 120000,
                'message' => 'End-of-year staff party. Need sound, lighting and a host for the awards section.',
                'status' => 'confirmed',
            ],
            [
                'name' => 'Sharon Chebet',
                'email' => 'sharon.chebet@example.com',
                'phone' => '+254 734 567 890',
                'event_type' => 'Private Party',
                'event_date' => '2027-03-06',
                'venue' => 'Private residence',
                'city' => 'Eldoret',
                'guests' => 80,
                'budget' => 45000,
                'message' => 'Birthday party — mostly dancehall and roots reggae, please.',
                'status' => 'pending',
            ],
        ];

        foreach ($bookings as $booking) {
            Booking::query()->updateOrCreate(
                ['email' => $booking['email'], 'event_date' => $booking['event_date']],
                $booking,
            );
        }

        $messages = [
            [
                'name' => 'Mercy Wambui',
                'email' => 'mercy.wambui@example.com',
                'phone' => '+254 701 234 567',
                'subject' => 'Radio guest mix booking',
                'message' => 'Hi Patiz, we would love to have you on our Saturday night show for a 30-minute guest mix. Are you available next month?',
                'is_read' => false,
            ],
            [
                'name' => 'Dennis Kiptoo',
                'email' => 'dennis.kiptoo@example.com',
                'phone' => null,
                'subject' => 'Merch sizing question',
                'message' => 'Hey! Does the heavyweight tee run true to size or should I size down? Planning to order two.',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $message) {
            ContactMessage::query()->updateOrCreate(
                ['email' => $message['email'], 'subject' => $message['subject']],
                $message,
            );
        }

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => 'fan@example.com'],
            ['is_active' => true],
        );
    }

    private function seedDeliveryZones(): void
    {
        $zones = [
            ['name' => 'Within Nairobi', 'fee' => 0, 'is_nairobi' => true, 'is_active' => true, 'sort_order' => 1],
            ['name' => 'Nairobi outskirts (Kitengela, Rongai, Ruiru, Juja)', 'fee' => 300, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 2],
            ['name' => 'Thika / Kiambu / Machakos', 'fee' => 400, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 3],
            ['name' => 'Nakuru / Naivasha', 'fee' => 500, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 4],
            ['name' => 'Mombasa / Coast', 'fee' => 700, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 5],
            ['name' => 'Kisumu / Western Kenya', 'fee' => 700, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 6],
            ['name' => 'Eldoret / Rift Valley', 'fee' => 700, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 7],
            ['name' => 'Other location in Kenya', 'fee' => 800, 'is_nairobi' => false, 'is_active' => true, 'sort_order' => 8],
        ];

        foreach ($zones as $zone) {
            DeliveryZone::query()->updateOrCreate(
                ['name' => $zone['name']],
                $zone,
            );
        }
    }
}
