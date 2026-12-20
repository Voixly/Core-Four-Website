<?php

namespace App\Support;

class SiteSeo
{
    public const DEFAULT_TITLE = 'Houston Roof Repair & Commercial Roofing | Core Four';

    public const DEFAULT_DESCRIPTION = 'Roof repair and commercial roofing across Greater Houston, from our Tomball shop. Metal, tile, TPO, and storm tarping. Austin and Dallas are scheduled.';

    public const CONTENT_UPDATED = '2026-12-20';

    public const SHARE_PATH = '/images/social-share.webp';

    public const SHARE_WIDTH = 1200;

    public const SHARE_HEIGHT = 676;

    public const SHARE_ALT = 'Core Four Roofing — a Texas home with the Houston skyline';

    public const SHARE_TYPE = 'image/webp';

    public const THEME_COLOR = '#269A47';

    public const FACEBOOK = 'https://www.facebook.com/corefourroofing/';

    public const INSTAGRAM = 'https://www.instagram.com/corefourroofing/';

    public const LINKEDIN = 'https://www.linkedin.com/company/core-four-roofing/';

    public const YELP = 'https://www.yelp.com/biz/core-four-roofing-tomball-3';

    /**
     * Public origin for canonicals, Open Graph, sitemap, and schema.
     * Local APP_URL hosts are never used — those leak into social cards.
     */
    public static function origin(): string
    {
        $configured = rtrim((string) config('app.public_url'), '/');
        $app = rtrim((string) config('app.url'), '/');
        $host = parse_url($app, PHP_URL_HOST) ?: '';

        if ($host === '' || in_array($host, ['127.0.0.1', 'localhost', '0.0.0.0'], true) || str_ends_with($host, '.local') || str_ends_with($host, '.hostingersite.com')) {
            return $configured !== '' ? $configured : 'https://corefourroofing.com';
        }

        return $app;
    }

    /**
     * Indexable URLs that are real routes, not records.
     * Cities, guides, and posts are added beside this list.
     * Thank-you, review, login, and admin URLs stay out.
     *
     * @return list<string>
     */
    public static function indexablePages(): array
    {
        $excluded = [
            'sitemap.xml',
            'robots.txt',
            'llms.txt',
            'up',
            'reviews',
            'thank-you',
            'login',
            'forgot-password',
            'prospects',
            'careers/thank-you',
        ];
        $excludedPrefixes = ['admin', 'account', 'api', 'chat', 'livewire', 'sanctum', '_ignition', 'telescope'];

        $paths = [];
        foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
            if (! in_array('GET', $route->methods(), true)) {
                continue;
            }

            $uses = $route->getAction('uses');
            if (is_string($uses) && str_contains($uses, 'RedirectController')) {
                continue;
            }

            $uri = trim($route->uri(), '/');
            if ($uri === '') {
                $paths['/'] = '/';

                continue;
            }

            if (str_contains($uri, '{') || in_array($uri, $excluded, true)) {
                continue;
            }

            $prefix = strstr($uri, '/', true) ?: $uri;
            if (in_array($prefix, $excludedPrefixes, true)) {
                continue;
            }

            $paths['/'.$uri.'/'] = '/'.$uri.'/';
        }

        $list = array_values($paths);
        sort($list);
        $home = array_search('/', $list, true);
        if ($home !== false) {
            unset($list[$home]);
            array_unshift($list, '/');
        }

        return array_values($list);
    }

    public static function url(?string $path = null): string
    {
        $origin = rtrim(static::origin(), '/');

        if ($path === null || $path === '' || $path === '/') {
            return $origin.'/';
        }

        return $origin.'/'.ltrim($path, '/');
    }

    public static function current(): string
    {
        $path = request()->getPathInfo() ?: '/';
        if ($path !== '/' && ! str_ends_with($path, '/')) {
            $path .= '/';
        }

        return static::url($path);
    }

    /**
     * Search titles stay near 60 characters. The article h1 keeps the full headline.
     */
    public static function articleDocumentTitle(string $slug, string $title): string
    {
        return match ($slug) {
            'navigating-code-for-commercial-roof-drainage-systems' => 'Commercial Roof Drainage Code in Texas | Core Four',
            'beat-the-ercot-heat-bifacial-solar-prep-vs-commercial-roof-energy-efficiency' => 'Commercial Roof Energy Efficiency in Texas | Core Four',
            'thermal-drone-mapping-texas-commercial-roof-hail-damage' => 'Thermal Drone Mapping for Texas Roof Hail | Core Four',
            'beyond-the-manufacturers-brochure-why-elite-roofing-certifications-matter-in-property-management' => 'Why Roofing Certifications Matter | Core Four Roofing',
            'stop-tearing-it-down-how-restoration-extends-your-asset-value-by-ten-plus-years' => 'Commercial Roof Coatings That Add Ten Years | Core Four',
            'preserving-hospitality-assets-how-structural-roof-maintenance-protects-the-guest-experience' => 'Commercial Roof Maintenance for Hotels | Core Four',
            'the-flat-roof-lifespan-battle-choosing-the-right-system-for-your-texas-facility' => 'Choosing a Flat Roof System in Texas | Core Four',
            'decoding-commercial-roof-inspections-protecting-your-texas-facility-and-investment' => 'What a Commercial Roof Inspection Shows | Core Four',
            'paying-for-a-roof-without-draining-savings' => 'Paying for a Roof Without Draining Savings | Core Four',
            'invest-92l-gulf-storm-and-your-roof' => 'Invest 92L: Check the Roof Before Friday | Core Four',
            'questions-for-a-tomball-roofing-contractor' => 'Tomball Roofing Contractor Questions | Core Four',
            'what-a-commercial-roof-inspection-includes' => 'What a Commercial Roof Inspection Includes | Core Four',
            'do-roofers-replace-fascia' => 'Do Roofers Replace Fascia in Houston? | Core Four',
            'matching-shingles-after-a-repair' => 'Why New Shingles Do Not Match | Core Four',
            'a-roof-wedge-for-ponding-in-houston' => 'Roof Wedge for Ponding in Houston | Core Four',
            'roof-repair-in-cypress' => 'Roof Repair in Cypress, TX | Core Four',
            'hail-damage-roof-repair-north-of-houston' => 'Hail Damage Roof Repair North of Houston | Core Four',
            'golf-ball-hail-from-katy-to-tomball' => 'Golf Ball Hail in Katy and Tomball | Core Four',
            'what-changes-the-price-of-a-houston-roof' => 'What Changes a Houston Roof Price | Core Four',
            'a-leak-in-one-apartment' => 'Apartment Roof Leak Over One Unit | Core Four',
            'kickout-flashing-at-the-sidewall' => 'Kickout Flashing at the Sidewall | Core Four',
            'when-a-houston-roof-needs-a-permit' => 'Houston Roof Permit Rules | Core Four Roofing',
            'black-streaks-on-houston-shingles' => 'Black Streaks on Houston Shingles | Core Four',
            'soft-decking-on-a-tear-off' => 'Soft Roof Decking Found on Tear-Off | Core Four',
            'before-you-sign-a-roofing-contract' => 'Questions Before a Roofing Contract | Core Four',
            'chimney-cricket-behind-the-brick' => 'Chimney Cricket Behind the Brick | Core Four',
            'slate-on-an-older-houston-house' => 'Slate Roof Repair on an Older House | Core Four',
            'screws-on-a-porch-metal-roof' => 'Exposed Screws on a Porch Metal Roof | Core Four',
            'skylight-leak-that-is-the-flashing' => 'Skylight Leaks That Start in the Flashing | Core Four',
            'drip-edge-at-the-eave' => 'Drip Edge at the Eave of a Texas Roof | Core Four',
            'underlayment-under-texas-shingles' => 'Underlayment Under a Texas Shingle Roof | Core Four',
            'starter-shingles-and-wind' => 'Starter Shingles and Wind at the Eave | Core Four',
            'matching-shingles-after-a-repair' => 'Matching Shingles After a Roof Repair | Core Four',
            'live-oaks-over-a-houston-roof' => 'Live Oak Limbs Over a Houston Roof | Core Four',
            'a-satellite-dish-through-the-shingles' => 'Satellite Dish Holes in a Shingle Roof | Core Four',
            'fascia-rot-from-a-full-gutter' => 'Fascia Rot From a Gutter That Overflows | Core Four',
            'a-sagging-ridge-on-the-house' => 'Sagging Roof Ridge on a Houston House | Core Four',
            'ponding-water-on-a-low-slope-roof' => 'Ponding Water on a Low-Slope Roof | Core Four',
            'tpo-seams-in-texas-heat' => 'TPO Roof Seams in Texas Heat | Core Four',
            'parapet-coping-that-leaks' => 'Parapet Coping Leaks on a Flat Roof | Core Four',
            default => $title.' | Core Four Roofing',
        };
    }

    /**
     * Visible page graph: the business, the site, this URL, and a breadcrumb.
     *
     * @return array<string, mixed>
     */
    public static function pageGraph(string $title, string $description): array
    {
        $graph = static::organizationSchema()['@graph'];
        $home = static::url('/');
        $url = static::current();
        $crumbs = static::breadcrumbs();

        $graph[] = [
            '@type' => 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $title,
            'description' => $description,
            'inLanguage' => 'en-US',
            'isPartOf' => ['@id' => $home.'#website'],
            'about' => ['@id' => $home.'#business'],
            'breadcrumb' => count($crumbs) > 1 ? ['@id' => $url.'#breadcrumb'] : null,
        ];

        if (count($crumbs) > 1) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $url.'#breadcrumb',
                'itemListElement' => array_map(fn (array $crumb, int $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['item'],
                ], $crumbs, array_keys($crumbs)),
            ];
        }

        $graph = array_map(function (array $node) {
            return array_filter($node, fn ($value) => $value !== null);
        }, $graph);

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * A useful alt when the captured page left the attribute blank.
     */
    public static function imageAlt(?string $src, ?string $alt = null, string $fallback = 'Core Four Roofing project'): string
    {
        $alt = trim((string) $alt);
        if ($alt !== '') {
            return $alt;
        }

        $file = strtolower(urldecode(basename((string) (parse_url((string) $src, PHP_URL_PATH) ?: $src))));
        $file = preg_replace('/\.[a-z0-9]+$/', '', $file) ?? $file;

        $rules = [
            'home-advisor' => 'HomeAdvisor Screened and Approved badge',
            'angi' => 'Angi Super Service Award 2024 badge',
            'bbb' => 'BBB accredited business badge',
            'houston-area-roofing' => 'Houston Area Roofing Contractors Association member badge',
            'rcat' => 'Roofing Contractors Association of Texas member badge',
            'certainteed' => 'CertainTeed Select ShingleMaster badge',
            'gaf' => 'GAF Certified contractor badge',
            'malarkey' => 'Malarkey Emerald Pro Contractor badge',
            'iko' => 'IKO Craftsman Premier Contractor badge',
            'partner-decra' => 'DECRA roofing partner badge',
            'decra-villa' => 'DECRA Villa stone-coated steel roof',
            'decra' => 'Stone-coated steel roof by Core Four Roofing',
            'roof_reapair' => 'Core Four roof repair and maintenance',
            'roof_replacement' => 'Core Four roof replacement',
            'asphalt' => 'Asphalt shingle roof by Core Four Roofing',
            'synthetic' => 'Synthetic shingle roof by Core Four Roofing',
            'stone-coated' => 'Stone-coated steel roof by Core Four Roofing',
            'metal' => 'Metal roof by Core Four Roofing',
            'tpo' => 'TPO commercial roof by Core Four Roofing',
            'emergency' => 'Emergency roof repair by Core Four Roofing',
            'tarp' => 'Storm tarp installed by Core Four Roofing',
            'insurance' => 'Roof documented for an insurance claim',
            'community' => 'Core Four Roofing in the community',
            'hero_before' => 'Roof before Core Four Roofing work',
            'hero_after' => 'Roof after Core Four Roofing work',
            'commercial' => 'Commercial roof by Core Four Roofing',
            'residential' => 'Residential roof by Core Four Roofing',
        ];

        foreach ($rules as $needle => $label) {
            if (str_contains($file, $needle)) {
                return $label;
            }
        }

        return $fallback;
    }

    public static function fillEmptyAlts(string $html): string
    {
        $filled = preg_replace_callback('/<img\b[^>]*>/i', function (array $match): string {
            $tag = $match[0];
            if (preg_match('/\balt=("|\')(.*?)\1/i', $tag, $existing) && trim(html_entity_decode($existing[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')) !== '') {
                return $tag;
            }
            if (! preg_match('/\bsrc=("|\')(.*?)\1/i', $tag, $src)) {
                return $tag;
            }

            $label = htmlspecialchars(static::imageAlt(html_entity_decode($src[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('/\balt=("|\').*?\1/i', $tag)) {
                return preg_replace('/\balt=("|\').*?\1/i', 'alt="'.$label.'"', $tag, 1) ?? $tag;
            }

            return preg_replace('/<img\b/i', '<img alt="'.$label.'"', $tag, 1) ?? $tag;
        }, $html);

        return $filled ?? $html;
    }

    /**
     * @return list<array{name: string, item: string}>
     */
    public static function breadcrumbs(): array
    {
        $path = trim(request()->getPathInfo() ?: '/', '/');
        $crumbs = [['name' => 'Home', 'item' => static::url('/')]];
        if ($path === '') {
            return $crumbs;
        }

        $names = [
            'residential-roofing' => 'Residential roofing',
            'commercial-roofing' => 'Commercial roofing',
            'asphalt-shingles' => 'Asphalt shingles',
            'metal-roofs' => 'Metal roofs',
            'stone-coated-steel' => 'Stone-coated steel',
            'tile-roofs' => 'Tile roofs',
            'slate-roofs' => 'Slate roofs',
            'synthetic-roofs' => 'Synthetic roofs',
            'roof-repair' => 'Roof repair',
            'roof-installation' => 'Roof replacement',
            'roof-inspections' => 'Roof inspections',
            'roof-replacement-installation' => 'Roof replacement',
            'repair-preventative-maintenance' => 'Repair and maintenance',
            'coatings-restoration' => 'Coatings and restoration',
            'inspections-condition-reports' => 'Inspections',
            'insurance-claims' => 'Insurance claims',
            'storm-emergency' => 'Storm and emergency',
            'financing' => 'Financing',
            'about-core-four-roofing' => 'About',
            'service-areas' => 'Service areas',
            'contact-core-four-roofing' => 'Contact',
            'careers' => 'Careers',
            'blog' => 'Blog',
            'guides' => 'Guides',
            'privacy-policy' => 'Privacy policy',
            'terms' => 'Terms of use',
        ];

        $built = '';
        foreach (explode('/', $path) as $segment) {
            $built .= '/'.$segment;
            $crumbs[] = [
                'name' => $names[$segment] ?? ucwords(str_replace('-', ' ', $segment)),
                'item' => static::url($built.'/'),
            ];
        }

        return $crumbs;
    }

    public static function shareImage(): string
    {
        return static::url(static::SHARE_PATH);
    }

    /**
     * @return list<string>
     */
    public static function sameAs(): array
    {
        return [static::FACEBOOK, static::INSTAGRAM, static::LINKEDIN, static::YELP];
    }

    /**
     * Title and description overlays for captured WordPress pages.
     *
     * @return array{title: string, description: string}
     */
    public static function forPage(string $slug): array
    {
        return static::pages()[$slug] ?? [
            'title' => static::DEFAULT_TITLE,
            'description' => static::DEFAULT_DESCRIPTION,
        ];
    }

    /**
     * Visible H1 overlays for captured WordPress pages.
     */
    public static function headingForPage(string $slug): ?string
    {
        return match ($slug) {
            'residential-roofing' => 'Residential roof repair and replacement in Houston',
            'commercial-roofing' => 'Commercial roofing across Greater Houston',
            'service-areas' => 'Roofing across Greater Houston, city by city',
            'storm-emergency' => '24/7 emergency roof repair in Greater Houston',
            'financing' => 'Roof financing for Greater Houston homes and buildings',
            'insurance-claims' => 'Roof insurance claim help in Greater Houston',
            'residential-roofing--asphalt-shingles' => 'Asphalt shingle roofing in Greater Houston',
            'residential-roofing--metal-roofs' => 'Metal roof replacement in Houston',
            'residential-roofing--synthetic-roofs' => 'F-Wave synthetic roofing in Greater Houston',
            'residential-roofing--stone-coated-steel' => 'Stone-coated steel roofing in Greater Houston',
            'residential-roofing--roof-repair' => 'Residential roof repair and leak detection in Houston',
            'residential-roofing--roof-installation' => 'Residential roof replacement in Greater Houston',
            'residential-roofing--roof-inspections' => 'Residential roof inspections in Greater Houston',
            'commercial-roofing--roof-replacement-installation' => 'Commercial roof replacement in Greater Houston',
            'commercial-roofing--repair-preventative-maintenance' => 'Commercial roof repair in Greater Houston',
            'commercial-roofing--inspections-condition-reports' => 'Commercial roof inspections in Greater Houston',
            'commercial-roofing--coatings-restoration' => 'Commercial roof coatings in Greater Houston',
            default => null,
        };
    }

    /**
     * @return array<string, array{title: string, description: string}>
     */
    public static function pages(): array
    {
        return [
            'residential-roofing' => [
                'title' => 'Residential Roofing in Houston | Core Four Roofing',
                'description' => 'Roof repair and replacement for Greater Houston homes. Shingles, metal, tile, and stone-coated steel from our Tomball shop.',
            ],
            'commercial-roofing' => [
                'title' => 'Commercial Roofing in Houston | Core Four Roofing',
                'description' => 'TPO, metal, coatings, and inspections for Greater Houston buildings. Crews work around tenants. The shop is in Tomball.',
            ],
            'service-areas' => [
                'title' => 'Greater Houston Roofing Service Areas | Core Four',
                'description' => 'Core Four roofs homes and buildings across Greater Houston from Tomball. Austin and Dallas jobs are scheduled. See the cities we cover.',
            ],
            'about-core-four-roofing' => [
                'title' => 'About Core Four Roofing | Texas Roofing Crew',
                'description' => 'Locally owned Texas roofing company based in Tomball. Integrity, efficiency, quality, and affordability on homes and commercial buildings.',
            ],
            'contact-core-four-roofing' => [
                'title' => 'Contact Core Four Roofing | Free Roof Inspection',
                'description' => 'Request a free roof inspection. Tomball office, (281) 541-0027. Commercial bids and residential storm assessments within 24 hours.',
            ],
            'storm-emergency' => [
                'title' => '24/7 Emergency Roof Repair in Houston | Core Four',
                'description' => 'Storm damage in Greater Houston? Same-day tarping, photo inspections, and insurance help from our Tomball shop.',
            ],
            'financing' => [
                'title' => 'Roof Financing in Houston | Core Four Roofing',
                'description' => 'Flexible monthly payments for a new roof. Apply with Core Four’s lending partners without draining savings or operating capital.',
            ],
            'insurance-claims' => [
                'title' => 'Roof Insurance Claims in Houston | Core Four',
                'description' => 'Hail or wind damage in Greater Houston? We document the roof, meet the adjuster, and fight for a full, code-compliant replacement.',
            ],
            'blog' => [
                'title' => 'Roofing Advice from Core Four | Texas Roofing Blog',
                'description' => 'Notes from the Core Four crew on Texas weather, commercial drainage, and keeping a tight roof over a home or building.',
            ],
            'residential-roofing--asphalt-shingles' => [
                'title' => 'Asphalt Shingle Roofing in Houston | Core Four',
                'description' => 'Architectural asphalt shingles built for Houston hail and heat, installed by Core Four with manufacturer warranties.',
            ],
            'residential-roofing--metal-roofs' => [
                'title' => 'Metal Roof Replacement in Houston | Core Four',
                'description' => 'Standing-seam metal roofs for Houston houses. Hidden fasteners, a solid deck, and porch screw-down kept off the main roof.',
            ],
            'residential-roofing--synthetic-roofs' => [
                'title' => 'F-Wave Synthetic Roofing in Houston | Core Four',
                'description' => 'Granule-free F-Wave synthetic shingles that look like slate or shake and stand up to Houston hail without the weight.',
            ],
            'residential-roofing--stone-coated-steel' => [
                'title' => 'Stone-Coated Steel Roofing in Houston | Core Four',
                'description' => 'Steel roofs with the look of tile, shake, or shingles — no cracking, splitting, or fading in Houston heat and hail.',
            ],
            'residential-roofing--roof-repair' => [
                'title' => 'Residential Roof Repair in Houston | Core Four',
                'description' => 'Leak detection and storm repairs for Greater Houston homes. Stop water now and keep a small leak from becoming a tear-off.',
            ],
            'residential-roofing--roof-installation' => [
                'title' => 'Roof Replacement in Houston | Core Four Roofing',
                'description' => 'Full tear-off and replacement for Greater Houston homes. Premium materials, one-to-three day installs, lifetime workmanship.',
            ],
            'residential-roofing--roof-inspections' => [
                'title' => 'Residential Roof Inspections in Houston | Core Four',
                'description' => 'Photo-documented roof inspections for Greater Houston homeowners and buyers. Know the deck before you buy or replace.',
            ],
            'commercial-roofing--roof-replacement-installation' => [
                'title' => 'Commercial Roof Replacement in Houston | Core Four',
                'description' => 'Full-scale commercial replacements and new installs — TPO, metal, and low-slope — without shutting the building down.',
            ],
            'commercial-roofing--repair-preventative-maintenance' => [
                'title' => 'Commercial Roof Repair in Houston | Core Four',
                'description' => 'Rapid leak repair and preventative maintenance for flat and low-slope roofs across Greater Houston.',
            ],
            'commercial-roofing--inspections-condition-reports' => [
                'title' => 'Commercial Roof Inspection in Houston | Core Four',
                'description' => 'Photo-documented commercial roof inspections and condition reports for Greater Houston property managers and owners.',
            ],
            'commercial-roofing--coatings-restoration' => [
                'title' => 'Commercial Roof Coatings in Houston | Core Four',
                'description' => 'Silicone and elastomeric coatings that waterproof a commercial roof and cut energy bills without a full tear-off.',
            ],
        ];
    }

    /**
     * Default JSON-LD for pages that do not supply their own graph.
     *
     * @return array<string, mixed>
     */
    public static function organizationSchema(): array
    {
        $home = static::url('/');

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'RoofingContractor',
                    '@id' => $home.'#business',
                    'name' => 'Core Four Roofing',
                    'url' => $home,
                    'telephone' => config('app.office_phone'),
                    'email' => 'hello@corefourroofing.com',
                    'image' => static::shareImage(),
                    'logo' => static::url('/images/android-chrome-512x512.png'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '22955 State Highway 249 Suite 26',
                        'addressLocality' => 'Tomball',
                        'addressRegion' => 'TX',
                        'postalCode' => '77375',
                        'addressCountry' => 'US',
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => 30.0972,
                        'longitude' => -95.6161,
                    ],
                    'areaServed' => [
                        ['@type' => 'City', 'name' => 'Houston'],
                        ['@type' => 'City', 'name' => 'Tomball'],
                        ['@type' => 'City', 'name' => 'Cypress'],
                        ['@type' => 'City', 'name' => 'Katy'],
                        ['@type' => 'City', 'name' => 'Humble'],
                        ['@type' => 'City', 'name' => 'The Woodlands'],
                        ['@type' => 'City', 'name' => 'Austin'],
                        ['@type' => 'City', 'name' => 'Dallas'],
                        ['@type' => 'State', 'name' => 'Texas'],
                    ],
                    'sameAs' => static::sameAs(),
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                            'opens' => '07:00',
                            'closes' => '19:00',
                        ],
                    ],
                    'priceRange' => '$$',
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $home.'#website',
                    'url' => $home,
                    'name' => 'Core Four Roofing',
                    'publisher' => ['@id' => $home.'#business'],
                    'inLanguage' => 'en-US',
                ],
            ],
        ];
    }

    /**
     * @param  array{slug: string, title: string, description: string, date: string, image: ?string}  $post
     * @return array<string, mixed>
     */
    public static function articleSchema(array $post): array
    {
        $url = static::url('/'.$post['slug'].'/');
        $image = ! empty($post['image']) ? static::url($post['image']) : static::shareImage();

        $home = static::url('/');

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BlogPosting',
                    '@id' => $url.'#article',
                    'headline' => $post['title'],
                    'description' => $post['description'],
                    'datePublished' => $post['date'],
                    'dateModified' => $post['date'],
                    'image' => $image,
                    'mainEntityOfPage' => $url,
                    'author' => [
                        '@type' => 'Organization',
                        'name' => 'Core Four Roofing',
                        'url' => $home,
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Core Four Roofing',
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => static::url('/images/android-chrome-512x512.png'),
                        ],
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $url.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => static::url('/blog/')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $url],
                    ],
                ],
            ],
        ];
    }
}
