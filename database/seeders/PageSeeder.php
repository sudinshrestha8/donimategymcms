<?php

namespace Database\Seeders;

use App\Cms\BlockRegistry;
use App\Enums\PublishStatus;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Default page layouts built from CMS blocks. Editors can change everything afterwards.
 */
class PageSeeder extends Seeder
{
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
        $plain = ['icon', 'color', 'columns', 'variant', 'image', 'media_side', 'source', 'limit', 'category', 'style', 'width', 'align', 'suffix'];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = array_map(fn (array $item): array => $this->translate($item), $value);
            } elseif (is_string($value) && ! in_array($key, $plain, true) && ! str_ends_with($key, '_url')) {
                $data[$key] = ['en' => $value];
            }
        }

        return $data;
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
                        'eyebrow' => 'Established 2020 · Kathmandu, Nepal',
                        'headline' => 'Building Digital Solutions for a',
                        'highlight' => 'Better Tomorrow',
                        'tagline' => 'Technology | Innovation | Growth',
                        'description' => 'Asian Himalaya I.T. Village delivers software, research, media, hardware support and capacity development trainings for government, donor-funded and private clients across Nepal.',
                        'primary_cta_label' => 'Our Services',
                        'primary_cta_url' => '/services',
                        'secondary_cta_label' => 'Contact Us',
                        'secondary_cta_url' => '/contact',
                        'variant' => 'split',
                        'highlights' => [
                            ['icon' => 'landmark', 'title' => 'Government Partner', 'text' => 'Portals and plans for federal, provincial and local governments'],
                            ['icon' => 'graduation-cap', 'title' => '53+ Training Programs', 'text' => 'Vocational, local government and online trainings'],
                            ['icon' => 'code', 'title' => 'End-to-end Delivery', 'text' => 'From concept and design to implementation and support'],
                        ],
                    ]),
                    $this->block('feature_cards', [
                        'eyebrow' => 'What we do',
                        'title' => 'Four Pillars of Our Expertise',
                        'subtitle' => 'Integrated services that take institutions from planning to working digital systems.',
                        'columns' => '4',
                        'cards' => [
                            ['icon' => 'graduation-cap', 'color' => 'accent', 'title' => 'Trainings', 'text' => 'Skill development for communities, institutions and professionals.', 'bullets' => "Vocational trainings\nLocal government capacity building\nOnline Digital Marketing & AI\nWorkshops", 'link_label' => 'Explore trainings', 'link_url' => '/trainings'],
                            ['icon' => 'code', 'color' => 'success', 'title' => 'Software Development', 'text' => 'Reliable web and mobile solutions built for real users.', 'bullets' => "Web portals & websites\nManagement information systems\nMobile applications\nUtility software", 'link_label' => 'View projects', 'link_url' => '/projects'],
                            ['icon' => 'microscope', 'color' => 'teal', 'title' => 'Research & Innovation', 'text' => 'Evidence-based planning for development programs.', 'bullets' => "Feasibility & baseline studies\nCapacity development plans\nDetailed project reports\nMonitoring & evaluation", 'link_label' => 'Our services', 'link_url' => '/services'],
                            ['icon' => 'server', 'color' => 'primary', 'title' => 'Hardware Support', 'text' => 'Dependable infrastructure for offices and labs.', 'bullets' => "Network setup & support\nI.T. equipment\nLab equipment\nServer administration", 'link_label' => 'Get support', 'link_url' => '/contact'],
                        ],
                    ]),
                    $this->block('image_text', [
                        'eyebrow' => 'About AHITV',
                        'title' => "Pioneering Nepal's Digital Infrastructure Since 2020",
                        'text' => "Asian Himalaya I.T. Village (P.) Ltd. is dedicated to planning, research, media, I.T. technology, hardware support, software development and trainings.\n\nWe bring together innovative, multidisciplinary professionals to deliver quality services from conceptual planning to design, implementation and operation.",
                        'bullets' => "Project identification, formulation and appraisal\nSurvey, design, implementation and supervision\nMonitoring, evaluation and data management",
                        'cta_label' => 'More about us',
                        'cta_url' => '/about',
                        'media_side' => 'right',
                        'card_title' => 'Company at a glance',
                        'card_subtitle' => 'Registered with the Office of the Company Registrar',
                        'facts' => [
                            ['icon' => 'calendar-check', 'label' => 'Established', 'value' => '22 Sept 2020'],
                            ['icon' => 'file-text', 'label' => 'Company Reg. No.', 'value' => '2412726/077/078'],
                            ['icon' => 'badge-check', 'label' => 'VAT No.', 'value' => '609804834'],
                            ['icon' => 'map-pin', 'label' => 'Head office', 'value' => 'Babarmahal, Kathmandu'],
                        ],
                    ], ['background' => 'soft']),
                    $this->block('brand_cards', [
                        'eyebrow' => 'Our brands',
                        'title' => 'Specialized Wings Under One Umbrella',
                        'subtitle' => 'Focused brands for education, coding and creative media, all backed by AHITV.',
                        'link_label' => 'Visit',
                    ]),
                    $this->block('stats', [
                        'title' => 'Our track record',
                        'items' => [
                            ['value' => 34, 'suffix' => '+', 'label' => 'Projects delivered', 'description' => 'For government and private clients'],
                            ['value' => 53, 'suffix' => '+', 'label' => 'Training programs', 'description' => '41 vocational and 12 local government'],
                            ['value' => 100, 'suffix' => '%', 'label' => 'Client commitment', 'description' => 'Support after project completion'],
                            ['value' => 7, 'suffix' => '', 'label' => 'Service areas', 'description' => 'From research to hardware support'],
                        ],
                    ], ['background' => 'primary']),
                    $this->block('project_showcase', [
                        'eyebrow' => 'Portfolio',
                        'title' => 'Featured Case Studies',
                        'subtitle' => 'Selected work for ministries, provinces, municipalities and private companies.',
                        'source' => 'featured',
                        'limit' => 3,
                        'card_link_label' => 'View project',
                        'cta_label' => 'View all projects',
                        'cta_url' => '/projects',
                    ]),
                    $this->block('feature_grid', [
                        'eyebrow' => 'Why choose us',
                        'title' => 'Why Partner With AHITV?',
                        'subtitle' => 'A legal, accountable partner with a team that sees projects through.',
                        'columns' => '3',
                        'items' => [
                            ['icon' => 'users', 'color' => 'primary', 'title' => 'Dedicated team', 'text' => 'Experienced professionals in I.T., engineering, research and management.'],
                            ['icon' => 'shield-check', 'color' => 'success', 'title' => 'Legal organization', 'text' => 'Registered company with satisfied clients across the country.'],
                            ['icon' => 'award', 'color' => 'accent', 'title' => 'International quality', 'text' => 'International-level quality maintained on every engagement.'],
                            ['icon' => 'timer', 'color' => 'teal', 'title' => 'On-time delivery', 'text' => 'Projects completed within the estimated time.'],
                            ['icon' => 'headphones', 'color' => 'secondary', 'title' => 'After-project support', 'text' => 'A good support scheme after project completion.'],
                            ['icon' => 'lightbulb', 'color' => 'primary', 'title' => 'Creative approach', 'text' => 'We explore and do things differently to make a difference.'],
                        ],
                    ], ['background' => 'soft']),
                    $this->block('client_logos', [
                        'eyebrow' => 'Trusted by',
                        'title' => 'Clients & Partners',
                    ]),
                    $this->block('news_feed', [
                        'eyebrow' => 'Updates',
                        'title' => 'Latest News & Cohort Admissions',
                        'subtitle' => 'Announcements, project milestones and open training cohorts.',
                        'category' => 'all',
                        'limit' => 3,
                        'read_more_label' => 'Read more',
                        'cta_label' => 'All news',
                        'cta_url' => '/news',
                    ]),
                    $this->block('cta_banner', [
                        'eyebrow' => "Let's work together",
                        'title' => 'Have a Project in Mind or Need Capacity Building?',
                        'text' => 'Tell us about your portal, MIS, research or training needs and our team will get back to you.',
                        'primary_cta_label' => 'Get a Quote',
                        'primary_cta_url' => '/contact',
                        'secondary_cta_label' => 'Call 01-5916981',
                        'secondary_cta_url' => 'tel:015916981',
                        'style' => 'gradient',
                    ]),
                ],
            ],
            'about' => [
                'title' => 'About Us',
                'seo_description' => 'Introduction, mission, objective and spirit of Asian Himalaya I.T. Village (P.) Ltd.',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'About us',
                        'title' => 'Asian Himalaya I.T. Village (P.) Ltd.',
                        'subtitle' => 'Building strong linkages between policy, program and research in Nepal since 2020.',
                    ]),
                    $this->block('rich_text', [
                        'eyebrow' => 'Introduction',
                        'title' => 'Who we are',
                        'body' => "Asian Himalaya I.T. Village (P.) Ltd. was established in 2020. It is dedicated to planning, research, media, I.T. technology, hardware support, software development and trainings. Through collaborative skill development, training and research activities, it seeks to build strong linkages between policy, program and research within Nepal and regions of the developing world.\n\nThe company provides services for project identification, project formulation and appraisal, survey and designing, implementation, monitoring and evaluation, operation and maintenance, data management and analysis, management improvement, supervision and hardware support.\n\nIts primary aim is to provide innovative solutions for planning, development and implementation in I.T. fields, including web applications, MIS, utility software, design software and supporting hardware.",
                        'width' => 'narrow',
                        'align' => 'left',
                    ]),
                    $this->block('feature_cards', [
                        'eyebrow' => 'Purpose',
                        'title' => 'What drives us',
                        'columns' => '2',
                        'cards' => [
                            ['icon' => 'target', 'color' => 'primary', 'title' => 'Our Mission', 'text' => '', 'bullets' => "Move ahead with a positive, constructive approach, building credible relations through training and research\nPush forward the boundaries and seek new avenues\nExplore and be different, for the sake of making a difference\nBring a creative revolution in I.T. software, hardware and skill development training"],
                            ['icon' => 'rocket', 'color' => 'accent', 'title' => 'Our Objective', 'text' => "Produce creative human potential and provide effective services to meet the challenges of the 21st century, enhancing our clients' brands through technology, I.T., training, research and consulting.", 'bullets' => ''],
                            ['icon' => 'lightbulb', 'color' => 'teal', 'title' => 'Our Motive', 'text' => 'We conceptualize I.T. consulting, training, research and strategy planning, and we work to achieve the objectives we set, nationally and internationally.', 'bullets' => ''],
                            ['icon' => 'heart-handshake', 'color' => 'secondary', 'title' => 'Our Spirit', 'text' => 'Our staff are enthusiastic, with a creative zeal. We love what we do and we love doing it as a team. We never give up.', 'bullets' => ''],
                        ],
                    ], ['background' => 'soft']),
                    $this->block('cta_banner', [
                        'title' => 'Work with a dedicated team of professionals',
                        'primary_cta_label' => 'Contact us',
                        'primary_cta_url' => '/contact',
                        'style' => 'gradient',
                    ]),
                ],
            ],
            'services' => [
                'title' => 'Services',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Services',
                        'title' => 'Scope of Services',
                        'subtitle' => 'Research, software, hardware and training services under one roof.',
                    ]),
                    $this->block('feature_grid', [
                        'title' => 'What we offer',
                        'columns' => '3',
                        'items' => [
                            ['icon' => 'file-search', 'color' => 'primary', 'title' => 'Research & Consulting', 'text' => 'Research and consulting work in the I.T. sector.'],
                            ['icon' => 'bar-chart', 'color' => 'teal', 'title' => 'Feasibility & Baseline Studies', 'text' => 'Feasibility studies and baseline evaluation in technical study and research.'],
                            ['icon' => 'monitor-smartphone', 'color' => 'success', 'title' => 'Website, MIS & Software', 'text' => 'Websites, management information systems and utility software.'],
                            ['icon' => 'network', 'color' => 'accent', 'title' => 'Hardware & Network Support', 'text' => 'Support for networks, I.T. equipment and lab equipment.'],
                            ['icon' => 'badge-check', 'color' => 'secondary', 'title' => 'Implementation & Evaluation', 'text' => 'Program implementation, evaluations and certifications.'],
                            ['icon' => 'graduation-cap', 'color' => 'primary', 'title' => 'Trainings & Workshops', 'text' => 'Trainings and workshops for institutions and communities.'],
                        ],
                    ]),
                    $this->block('cta_banner', [
                        'title' => 'Need one of these services?',
                        'primary_cta_label' => 'Request a quote',
                        'primary_cta_url' => '/contact',
                        'style' => 'accent',
                    ]),
                ],
            ],
            'projects' => [
                'title' => 'Projects',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Portfolio',
                        'title' => 'Our Projects',
                        'subtitle' => 'Web portals, MIS, mobile apps, documentaries, plans and DPRs delivered since 2020.',
                    ]),
                    $this->block('project_showcase', [
                        'title' => 'Latest work',
                        'source' => 'latest',
                        'limit' => 12,
                        'card_link_label' => 'View project',
                    ]),
                ],
            ],
            'trainings' => [
                'title' => 'Trainings',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Trainings',
                        'title' => 'Skill Development & Capacity Building',
                        'subtitle' => '41 vocational programs, 12 local government programs and online courses.',
                    ]),
                    $this->block('stats', [
                        'items' => [
                            ['value' => 41, 'suffix' => '', 'label' => 'Vocational programs', 'description' => 'Across 9 sectors'],
                            ['value' => 12, 'suffix' => '', 'label' => 'Local government programs', 'description' => '5 capacity development, 7 technical'],
                            ['value' => 40, 'suffix' => '', 'label' => 'Days per online course', 'description' => 'Digital Marketing and AI'],
                        ],
                    ], ['background' => 'soft']),
                    $this->block('feature_cards', [
                        'title' => 'Training areas',
                        'columns' => '3',
                        'cards' => [
                            ['icon' => 'monitor-smartphone', 'color' => 'accent', 'title' => 'Online Trainings', 'text' => '40 days, 40+ hours of live classes and 40+ hours of video lectures, with a certificate.', 'bullets' => "Digital Marketing\nArtificial Intelligence (AI)"],
                            ['icon' => 'wrench', 'color' => 'success', 'title' => 'Vocational Trainings', 'text' => 'Practical programs for local governments and communities.', 'bullets' => "Construction, Electrical, Mechanical\nAutomobile, Agriculture, Livestock\nAgro-Forestry, Garments & Handicrafts\nComputer & I.T."],
                            ['icon' => 'landmark', 'color' => 'primary', 'title' => 'Local Government Trainings', 'text' => 'Capacity development and technical programs for LG staff and representatives.', 'bullets' => "Public procurement & finance\nLegal mediation\nRoad and bridge design\nSurveying and quality control"],
                        ],
                    ]),
                    $this->block('news_feed', [
                        'title' => 'Open cohorts',
                        'category' => 'admission',
                        'limit' => 3,
                        'read_more_label' => 'Details',
                    ], ['background' => 'soft']),
                ],
            ],
            'ahdu' => [
                'title' => 'Asian Himalaya Digital University',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'AHDU',
                        'title' => 'Asian Himalaya Digital University',
                        'subtitle' => 'Digital trainings and digital education, a brand of Asian Himalaya I.T. Village.',
                    ]),
                    $this->block('feature_grid', [
                        'title' => 'Three pillars',
                        'columns' => '3',
                        'items' => [
                            ['icon' => 'timer', 'color' => 'primary', 'title' => 'Short-term Trainings', 'text' => 'Focused, practical courses for fast skill growth.'],
                            ['icon' => 'book-open', 'color' => 'accent', 'title' => 'Continuing Education', 'text' => 'Ongoing learning for working professionals.'],
                            ['icon' => 'graduation-cap', 'color' => 'success', 'title' => 'I.T. Academic Education', 'text' => 'Academic programs in the I.T. sector.'],
                        ],
                    ]),
                    $this->block('cta_banner', ['title' => 'Interested in our programs?', 'primary_cta_label' => 'Contact admissions', 'primary_cta_url' => '/contact', 'style' => 'gradient']),
                ],
            ],
            'coding-school' => [
                'title' => 'Asian Himalayan Coding School',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'AHCS',
                        'title' => 'Asian Himalayan Coding School',
                        'subtitle' => 'Child education based on fun coding and programming.',
                    ]),
                    $this->block('image_text', [
                        'title' => 'Learning to code should be fun',
                        'text' => 'Asian Himalayan Coding School (AHCS) is a brand under Asian Himalaya I.T. Village (P.) Ltd., with the specific motto of delivering child education based on fun coding and programming.',
                        'image' => MediaSeeder::CODING_SCHOOL_LOGO,
                        'media_side' => 'right',
                        'cta_label' => 'Talk to us',
                        'cta_url' => '/contact',
                    ]),
                ],
            ],
            'digi' => [
                'title' => 'Asian Himalaya Digi',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'AH-Digi',
                        'title' => 'Asian Himalaya Digi',
                        'subtitle' => 'A creative media and technology wing transforming brand concepts into powerful digital realities.',
                    ]),
                    $this->block('feature_grid', [
                        'title' => 'Core services',
                        'columns' => '3',
                        'items' => [
                            ['icon' => 'palette', 'color' => 'secondary', 'title' => 'Graphic Design', 'text' => 'Brand identities, logos, marketing collaterals and UI/UX assets.'],
                            ['icon' => 'megaphone', 'color' => 'accent', 'title' => 'Digital Marketing', 'text' => 'Social media management, SEO, targeted advertising and content strategy.'],
                            ['icon' => 'printer', 'color' => 'primary', 'title' => 'Printing Services', 'text' => 'Premium print media, corporate merchandise and large-format printing.'],
                            ['icon' => 'video', 'color' => 'teal', 'title' => 'Video Production', 'text' => 'Corporate and promotional videos, event coverage, motion graphics and post-production.'],
                            ['icon' => 'film', 'color' => 'success', 'title' => 'Documentary Preparation', 'text' => 'Research-based documentaries from concept and script to field production and final edit.'],
                        ],
                    ]),
                    $this->block('cta_banner', ['title' => 'Ready to grow your brand?', 'primary_cta_label' => 'Request a quote', 'primary_cta_url' => '/contact', 'style' => 'dark']),
                ],
            ],
            'news' => [
                'title' => 'News',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'News',
                        'title' => 'News & Announcements',
                        'subtitle' => 'Project milestones, trainings and admissions.',
                    ]),
                    $this->block('news_feed', [
                        'title' => 'Latest updates',
                        'category' => 'all',
                        'limit' => 12,
                        'read_more_label' => 'Read more',
                    ]),
                ],
            ],
            'contact' => [
                'title' => 'Contact',
                'blocks' => [
                    $this->block('page_header', [
                        'eyebrow' => 'Contact',
                        'title' => "Let's talk about your project",
                        'subtitle' => 'Reach our team by phone or email.',
                    ]),
                    $this->block('feature_grid', [
                        'title' => 'Get in touch',
                        'columns' => '3',
                        'items' => [
                            ['icon' => 'phone', 'color' => 'primary', 'title' => 'Phone', 'text' => '01-5916981 · 9851247261 · 9851247262 · 9851247264'],
                            ['icon' => 'mail', 'color' => 'accent', 'title' => 'Email', 'text' => 'it.village.asian.himalaya@gmail.com · training.it.asian.hitvillage@gmail.com'],
                            ['icon' => 'map-pin', 'color' => 'success', 'title' => 'Office', 'text' => 'Babarmahal, Kathmandu, Nepal'],
                        ],
                    ]),
                ],
            ],
        ];
    }
}
