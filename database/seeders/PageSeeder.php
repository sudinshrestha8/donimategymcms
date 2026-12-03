<?php

namespace Database\Seeders;

use App\Cms\BlockRegistry;
use App\Enums\PublishStatus;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Default page layouts for DOMIN8 FIT CLUB, built from CMS blocks.
 * Editors can change everything afterwards in the page builder.
 *
 * Content comes from the "DOMIN8 FIT CLUB Website Requirements" document: pricing, facilities
 * and contact number are exact. The member reviews and gallery captions are sample content and
 * the gallery pictures are branded placeholders, so replace them with genuine ones.
 */
class PageSeeder extends Seeder
{
    private const string JOIN_URL = '/membership';

    public function __construct(private BlockRegistry $blocks) {}

    public function run(): void
    {
        foreach ($this->pages() as $slug => $page) {
            Page::query()->updateOrCreate(['slug' => $slug], [
                'title' => ['en' => $page['title']],
                'seo' => ['title' => ['en' => $page['seo_title'] ?? ''], 'description' => ['en' => $page['seo_description'] ?? '']],
                'status' => PublishStatus::Published,
                'blocks' => $page['blocks'],
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $settings
     * @return array{id: string, type: string, enabled: bool, settings: array<string, mixed>, data: array<string, mixed>}
     */
    private function block(string $type, array $data, array $settings = []): array
    {
        $definition = $this->blocks->find($type)->toArray();

        return [
            'id' => (string) Str::uuid(),
            'type' => $type,
            'enabled' => true,
            'settings' => [...$definition['settingsDefaults'], ...$settings],
            'data' => [...$definition['defaults'], ...$this->translate($data)],
        ];
    }

    /**
     * Wraps plain strings in {en} so seed data stays readable. Keys listed in $plain stay as-is.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function translate(array $data): array
    {
        $plain = [
            'icon', 'color', 'columns', 'variant', 'image', 'media_side', 'source', 'limit', 'category', 'style',
            'width', 'align', 'suffix', 'phone', 'price', 'currency', 'name', 'map_query', 'admission_price',
            'photo', 'rating',
        ];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = array_map(fn (array $item): array => $this->translate($item), $value);
            } elseif (is_string($value) && ! in_array($key, $plain, true) && ! str_ends_with($key, '_url')) {
                $data[$key] = ['en' => $value];
            }
        }

        return $data;
    }

    private function joinUrl(): string
    {
        return 'https://wa.me/'.SettingsSeeder::WHATSAPP.'?text='.rawurlencode('Hi DOMIN8 FIT CLUB, I would like to join.');
    }

    /**
     * The membership packages from the price list. Every price is in NPR.
     *
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    private function pricing(array $settings = []): array
    {
        return $this->block('pricing', [
            'eyebrow' => 'Membership & pricing',
            'title' => 'Choose your plan',
            'subtitle' => 'Simple, transparent prices in NPR. Pick the package that fits your routine.',
            'currency' => 'NPR',
            'columns' => '4',
            'groups' => [
                [
                    'title' => 'Daily Pass',
                    'icon' => 'ticket',
                    'description' => 'Train for a day, no commitment.',
                    'badge' => '',
                    'featured' => false,
                    'plans' => [
                        ['duration' => 'Per day', 'price' => '400'],
                    ],
                ],
                [
                    'title' => 'Gym + Cardio',
                    'icon' => 'heart-pulse',
                    'description' => 'Full access to strength and cardio floors.',
                    'badge' => 'Full access',
                    'featured' => true,
                    'plans' => [
                        ['duration' => 'Monthly', 'price' => '4,500'],
                        ['duration' => '3 Months', 'price' => '10,500'],
                        ['duration' => '6 Months', 'price' => '20,000'],
                        ['duration' => 'Yearly', 'price' => '35,000'],
                    ],
                ],
                [
                    'title' => 'Gym Only',
                    'icon' => 'dumbbell',
                    'description' => 'Strength training and free weights.',
                    'badge' => '',
                    'featured' => false,
                    'plans' => [
                        ['duration' => 'Monthly', 'price' => '3,500'],
                        ['duration' => '3 Months', 'price' => '8,500'],
                        ['duration' => '6 Months', 'price' => '15,000'],
                        ['duration' => 'Yearly', 'price' => '27,000'],
                    ],
                ],
                [
                    'title' => 'Locker',
                    'icon' => 'lock',
                    'description' => 'Keep your things safe while you train.',
                    'badge' => '',
                    'featured' => false,
                    'plans' => [
                        ['duration' => 'Monthly', 'price' => '500'],
                        ['duration' => '3 Months', 'price' => '1,050'],
                        ['duration' => 'Yearly', 'price' => '2,400'],
                    ],
                ],
            ],
            'admission_label' => 'Admission fee',
            'admission_price' => '1,000',
            'footnote' => 'A one-time admission fee applies when you join. Ask our team about the best package for your goals.',
            'cta_label' => 'Join Now',
            'cta_url' => $this->joinUrl(),
        ], $settings);
    }

    /**
     * @return array<string, mixed>
     */
    private function facilitiesGrid(string $columns = '4'): array
    {
        return $this->block('feature_grid', [
            'eyebrow' => 'Everything you need',
            'title' => 'Our Facilities',
            'subtitle' => 'A clean, comfortable space with the amenities that make every session easier.',
            'columns' => $columns,
            'items' => [
                ['icon' => 'dumbbell', 'color' => 'primary', 'title' => 'Gym & strength training', 'text' => 'Quality equipment for building strength, size and confidence.'],
                ['icon' => 'heart-pulse', 'color' => 'accent', 'title' => 'Gym + cardio', 'text' => 'Cardio machines alongside the strength floor, all in one place.'],
                ['icon' => 'shower-head', 'color' => 'primary', 'title' => 'Shower facilities', 'text' => 'Freshen up after your workout before heading out.'],
                ['icon' => 'wifi', 'color' => 'accent', 'title' => 'Free Wi-Fi', 'text' => 'Stay connected while you train, at no extra cost.'],
                ['icon' => 'car', 'color' => 'primary', 'title' => 'Free parking', 'text' => 'Easy, free parking for members and visitors.'],
                ['icon' => 'glass-water', 'color' => 'accent', 'title' => 'Free drinking water', 'text' => 'Stay hydrated through every set.'],
                ['icon' => 'user-check', 'color' => 'primary', 'title' => 'General trainer available', 'text' => 'A trainer on the floor to guide your form and routine.'],
                ['icon' => 'lock', 'color' => 'accent', 'title' => 'Lockers', 'text' => 'Optional monthly, 3-month or yearly locker plans.'],
            ],
        ], ['background' => 'soft']);
    }

    /**
     * @return array<string, mixed>
     */
    private function contactBlock(string $title = 'Visit DOMIN8 FIT CLUB'): array
    {
        return $this->block('contact', [
            'eyebrow' => 'Contact us',
            'title' => $title,
            'subtitle' => 'Call, message us on WhatsApp, follow us on Instagram or drop by the club.',
            'show_map' => true,
            'map_query' => '',
            'whatsapp_label' => 'Chat on WhatsApp',
            'call_label' => 'Call us',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function joinBanner(string $title = 'Ready to build your strongest self?'): array
    {
        return $this->block('cta_banner', [
            'eyebrow' => 'Join DOMIN8 FIT CLUB',
            'title' => $title,
            'text' => 'Walk in today, or call '.SettingsSeeder::PHONE.' and our team will help you pick the right plan.',
            'primary_cta_label' => 'Join Now',
            'primary_cta_url' => self::JOIN_URL,
            'secondary_cta_label' => 'Call '.SettingsSeeder::PHONE,
            'secondary_cta_url' => 'tel:'.SettingsSeeder::PHONE,
            'style' => 'gradient',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function galleryBlock(string $title = 'Inside the club'): array
    {
        $photos = [
            ['Gym interior', 'The main gym floor'],
            ['Strength training area', 'Strength zone'],
            ['Cardio machines', 'Cardio area'],
            ['Gym equipment', 'Equipment'],
            ['Members training', 'Training sessions'],
            ['Overall gym environment', 'The DOMIN8 vibe'],
        ];

        return $this->block('gallery', [
            'eyebrow' => 'Gym gallery',
            'title' => $title,
            'subtitle' => 'A look at the floor, the equipment and the energy of DOMIN8 FIT CLUB.',
            'photos' => array_map(
                fn (array $photo, int $index): array => [
                    'image' => 'media/gallery-'.($index + 1).'.jpg',
                    'alt_text' => $photo[0],
                    'caption' => $photo[1],
                ],
                $photos,
                array_keys($photos),
            ),
        ], ['background' => 'soft']);
    }

    /**
     * @return array<string, array{title: string, seo_title?: string, seo_description?: string, blocks: list<array<string, mixed>>}>
     */
    private function pages(): array
    {
        return [
            Page::HOME_SLUG => [
                'title' => 'Home',
                'blocks' => [
                    $this->block('hero', [
                        'eyebrow' => 'DOMIN8 FIT CLUB',
                        'headline' => 'Build your strongest',
                        'highlight' => 'self.',
                        'tagline' => 'Strength | Cardio | Discipline',
                        'description' => 'A premium, modern and professional fitness club for people who want real results. Train on quality equipment, in a clean space, with a trainer on the floor to guide you.',
                        'primary_cta_label' => 'Join Now',
                        'primary_cta_url' => self::JOIN_URL,
                        'secondary_cta_label' => 'Contact Us',
                        'secondary_cta_url' => '/contact',
                        'phone' => SettingsSeeder::PHONE,
                        'variant' => 'split',
                        'highlights' => [
                            ['icon' => 'dumbbell', 'title' => 'Gym + Cardio', 'text' => 'Strength and cardio under one roof'],
                            ['icon' => 'user-check', 'title' => 'General trainer', 'text' => 'Guidance on the gym floor'],
                            ['icon' => 'wifi', 'title' => 'Free Wi-Fi & parking', 'text' => 'Plus free drinking water'],
                        ],
                    ]),
                    $this->block('image_text', [
                        'eyebrow' => 'About DOMIN8 FIT CLUB',
                        'title' => 'More than a gym. A place to dominate your goals.',
                        'text' => "DOMIN8 FIT CLUB is built around one idea: build your strongest self.\n\nWe combine quality strength and cardio equipment with a clean, motivating space and a general trainer on the floor, so every member, from first-timer to seasoned lifter, can train with confidence.",
                        'bullets' => "Strength training and cardio\nShower facilities\nFree Wi-Fi, parking and drinking water\nGeneral trainer available",
                        'cta_label' => 'More about us',
                        'cta_url' => '/about',
                        'media_side' => 'right',
                        'image' => 'media/gallery-2.jpg',
                        'card_title' => 'At a glance',
                        'card_subtitle' => 'DOMIN8 FIT CLUB',
                        'facts' => [
                            ['icon' => 'ticket', 'label' => 'Daily pass', 'value' => 'NPR 400 per day'],
                            ['icon' => 'badge-check', 'label' => 'Admission fee', 'value' => 'NPR 1,000'],
                            ['icon' => 'phone', 'label' => 'Call us', 'value' => SettingsSeeder::PHONE],
                        ],
                    ]),
                    $this->facilitiesGrid(),
                    $this->pricing(),
                    $this->galleryBlock(),
                    $this->block('testimonials', [
                        'eyebrow' => 'Member reviews',
                        'title' => 'What our members say',
                        'subtitle' => 'Real feedback from the people who train with us.',
                        'reviews' => [
                            ['name' => 'Rohan T.', 'role' => 'DOMIN8 member', 'rating' => '5', 'quote' => 'Clean gym, good equipment and a trainer who is always around to help with form. I look forward to every session.'],
                            ['name' => 'Sneha K.', 'role' => 'DOMIN8 member', 'rating' => '5', 'quote' => 'The Gym + Cardio plan is perfect for me. Showers, parking and Wi-Fi make it easy to fit training into a busy day.'],
                            ['name' => 'Bikash M.', 'role' => 'DOMIN8 member', 'rating' => '5', 'quote' => 'Great atmosphere and fair prices. The staff are friendly and the whole place keeps you motivated.'],
                        ],
                    ], ['anchor' => 'reviews']),
                    $this->contactBlock(),
                    $this->joinBanner(),
                ],
            ],
            'about' => [
                'title' => 'About Us',
                'seo_description' => 'About DOMIN8 FIT CLUB, a premium, modern fitness club built to help you build your strongest self.',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'About us',
                        'title' => 'About DOMIN8 FIT CLUB',
                        'subtitle' => 'Build your strongest self.',
                    ]),
                    $this->block('image_text', [
                        'eyebrow' => 'Who we are',
                        'title' => 'A premium, modern and professional fitness club',
                        'text' => "DOMIN8 FIT CLUB was created for people who take their training seriously and for those just getting started.\n\nWe pair strength and cardio equipment with a clean, welcoming environment, thoughtful amenities and a general trainer on the floor, so you can focus on what matters: getting stronger every day.",
                        'bullets' => "Gym and strength training\nGym + cardio facilities\nShower facilities\nGeneral trainer available",
                        'cta_label' => 'See membership plans',
                        'cta_url' => '/membership',
                        'media_side' => 'right',
                        'image' => 'media/gallery-1.jpg',
                    ]),
                    $this->block('feature_grid', [
                        'eyebrow' => 'Why DOMIN8',
                        'title' => 'Why train with us',
                        'columns' => '3',
                        'items' => [
                            ['icon' => 'dumbbell', 'color' => 'primary', 'title' => 'Strength & cardio', 'text' => 'Choose Gym + Cardio or Gym Only to match your goals.'],
                            ['icon' => 'user-check', 'color' => 'accent', 'title' => 'Trainer on the floor', 'text' => 'A general trainer is available to guide your sessions.'],
                            ['icon' => 'calendar-check', 'color' => 'primary', 'title' => 'Flexible plans', 'text' => 'From a daily pass to a yearly membership.'],
                            ['icon' => 'shower-head', 'color' => 'accent', 'title' => 'Fresh up after', 'text' => 'Shower facilities for after your workout.'],
                            ['icon' => 'wifi', 'color' => 'primary', 'title' => 'Free extras', 'text' => 'Free Wi-Fi, free parking and free drinking water.'],
                            ['icon' => 'lock', 'color' => 'accent', 'title' => 'Lockers available', 'text' => 'Secure your belongings with a locker plan.'],
                        ],
                    ], ['background' => 'soft']),
                    $this->joinBanner('Come train with us'),
                ],
            ],
            'facilities' => [
                'title' => 'Facilities',
                'seo_description' => 'Gym and strength training, cardio, showers, free Wi-Fi, free parking, free drinking water and a general trainer at DOMIN8 FIT CLUB.',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Facilities & services',
                        'title' => 'Our Facilities',
                        'subtitle' => 'Everything you need for a great workout, under one roof.',
                    ]),
                    $this->facilitiesGrid(),
                    $this->block('feature_cards', [
                        'eyebrow' => 'Train your way',
                        'title' => 'Two ways to train',
                        'columns' => '2',
                        'cards' => [
                            ['icon' => 'heart-pulse', 'color' => 'primary', 'title' => 'Gym + Cardio', 'text' => 'Access both the strength floor and the cardio equipment.', 'bullets' => "Strength training\nCardio facilities\nGeneral trainer available", 'link_label' => 'See prices', 'link_url' => '/membership'],
                            ['icon' => 'dumbbell', 'color' => 'accent', 'title' => 'Gym Only', 'text' => 'Focus purely on strength training at a lower monthly price.', 'bullets' => "Strength training\nGeneral trainer available\nShower facilities", 'link_label' => 'See prices', 'link_url' => '/membership'],
                        ],
                    ]),
                    $this->joinBanner(),
                ],
            ],
            'membership' => [
                'title' => 'Membership',
                'seo_description' => 'DOMIN8 FIT CLUB membership plans and prices in NPR: daily pass, Gym + Cardio, Gym Only and locker. Admission fee NPR 1,000.',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Membership & pricing',
                        'title' => 'Membership Plans',
                        'subtitle' => 'Daily passes to yearly memberships, with clear prices in NPR.',
                    ]),
                    $this->pricing(),
                    $this->block('feature_grid', [
                        'eyebrow' => 'Included with every plan',
                        'title' => 'More value for every rupee',
                        'columns' => '4',
                        'items' => [
                            ['icon' => 'user-check', 'color' => 'primary', 'title' => 'General trainer', 'text' => 'Guidance on the gym floor.'],
                            ['icon' => 'shower-head', 'color' => 'accent', 'title' => 'Showers', 'text' => 'Freshen up after training.'],
                            ['icon' => 'wifi', 'color' => 'primary', 'title' => 'Free Wi-Fi', 'text' => 'Stay connected.'],
                            ['icon' => 'car', 'color' => 'accent', 'title' => 'Free parking', 'text' => 'Park with ease.'],
                        ],
                    ], ['background' => 'soft']),
                    $this->joinBanner('Not sure which plan fits you?'),
                ],
            ],
            'gallery' => [
                'title' => 'Gallery',
                'seo_description' => 'Photos and videos of the DOMIN8 FIT CLUB gym interior, equipment and workouts.',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Gym gallery',
                        'title' => 'Inside DOMIN8 FIT CLUB',
                        'subtitle' => 'The interior, the equipment, the workouts and the energy.',
                    ]),
                    $this->galleryBlock('Photos'),
                    $this->block('video', [
                        'eyebrow' => 'Watch',
                        'title' => 'Workout & training videos',
                        'subtitle' => 'See DOMIN8 FIT CLUB in action.',
                    ]),
                    $this->joinBanner('Want to see it in person?'),
                ],
            ],
            'contact' => [
                'title' => 'Contact',
                'seo_description' => 'Contact DOMIN8 FIT CLUB: call 9861059492, message us on WhatsApp, follow us on Instagram or find us on the map.',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Contact us',
                        'title' => 'Get in touch',
                        'subtitle' => 'Questions about plans, timings or facilities? We are happy to help.',
                    ]),
                    $this->contactBlock('Talk to the DOMIN8 team'),
                ],
            ],
        ];
    }
}
