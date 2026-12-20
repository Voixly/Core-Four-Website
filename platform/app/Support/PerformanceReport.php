<?php

namespace App\Support;

use App\Models\City;
use Illuminate\Support\Collection;

class PerformanceReport
{
    public string $title = 'Performance report 2026';

    public string $window = 'Nov 15 – Dec 18, 2026';

    public string $gbpWindow = 'Nov 14 – Dec 17, 2026';

    public string $gaWindow = 'Nov 15 – Dec 18, 2026';

    public string $ytd = 'Latest window · search, analytics, social, and listing through Dec 18, 2026';

    public string $prepared = 'Dec 20, 2026';

    public string $filename = 'core-four-performance-report-2026.pdf';

    /**
     * @return array<string, mixed>
     */
    public static function make(): array
    {
        $report = new self;

        return [
            'meta' => [
                'title' => $report->title,
                'window' => $report->window,
                'gbp_window' => $report->gbpWindow,
                'ga_window' => $report->gaWindow,
                'ytd' => $report->ytd,
                'prepared' => $report->prepared,
                'filename' => $report->filename,
                'location' => '22955 TX-249 Ste 26, Tomball, TX',
                'growth' => '~12%',
            ],
            'queries' => $report->queries(),
            'pages' => $report->pages(),
            'posts' => $report->posts(),
            'landings' => $report->landings(),
            'listings' => $report->listings(),
            'press' => $report->press(),
            'charts' => $report->charts(),
        ];
    }

    /**
     * @return list<array{query: string, clicks: int, impressions: int, position: float}>
     */
    public function queries(): array
    {
        return [
            ['query' => 'core four roofing', 'clicks' => 17, 'change' => '−50%'],
            ['query' => 'roofing in austin tx', 'clicks' => 1, 'change' => 'New'],
            ['query' => 'tile roof repairs', 'clicks' => 1, 'change' => 'New'],
        ];
    }

    /**
     * @return list<array{page: string, clicks: int, impressions: int}>
     */
    public function pages(): array
    {
        return [
            ['page' => '/', 'clicks' => 38, 'change' => '−17%'],
            ['page' => '/residential-roofing-in-tomball-tx/', 'clicks' => 2, 'change' => 'New'],
            ['page' => 'www.corefourroofing.com/', 'clicks' => 1, 'change' => '−80%'],
            ['page' => '/a-sagging-ridge-on-the-house/', 'clicks' => 1, 'change' => 'New'],
            ['page' => '/about-core-four-roofing/', 'clicks' => 1, 'change' => 'New'],
            ['page' => '/golf-ball-hail-from-katy-to-tomball/', 'clicks' => 1, 'change' => 'New'],
            ['page' => '/residential-roofing/tile-roofs/', 'clicks' => 1, 'change' => 'New'],
            ['page' => '/service-areas/', 'clicks' => 1, 'change' => '−50%'],
            ['page' => '/the-flat-roof-lifespan-battle-choosing-the-right-system-for-your-texas-facility/', 'clicks' => 1, 'change' => 'New'],
        ];
    }

    /**
     * Articles that name Core Four, checked on the publications’ sites Dec 20, 2026.
     *
     * @return list<array{date: string, publication: string, title: string, url: string}>
     */
    public function press(): array
    {
        return [
            [
                'date' => 'Dec 4, 2026',
                'publication' => 'Texas Gazette',
                'title' => 'After a Texas Storm: How to Check Your Roof and Pick a Roofer',
                'url' => 'https://txgazette.com/articles/after-a-texas-storm-how-to-check-your-roof-and-pick-a-roofer',
            ],
            [
                'date' => 'Oct 19, 2026',
                'publication' => 'Texas Gazette',
                'title' => 'Commercial Roofing in Houston: TPO, Metal or a Roof Coating?',
                'url' => 'https://txgazette.com/articles/commercial-roofing-in-houston-tpo-metal-or-a-roof-coating',
            ],
            [
                'date' => 'Oct 19, 2026',
                'publication' => 'Texas Gazette',
                'title' => 'Roof Replacement in Tomball, TX: How to Tell Your Roof Is Finished',
                'url' => 'https://txgazette.com/articles/roof-replacement-in-tomball-tx-how-to-tell-your-roof-is-finished',
            ],
            [
                'date' => 'Oct 13, 2026',
                'publication' => 'Dock Line Magazine',
                'title' => 'Four Questions Before Anyone Touches the Roof on a North Houston House',
                'url' => 'https://docklinemagazine.com/business/four-questions-residential-roof-tomball-woodlands-conroe',
            ],
            [
                'date' => 'Oct 10, 2026',
                'publication' => 'Dock Line Magazine',
                'title' => 'Repair or replace: shingles, metal, and stone-coated steel on Houston-area houses',
                'url' => 'https://docklinemagazine.com/business/repair-or-replace-houston-roof-shingles-metal-steel',
            ],
            [
                'date' => 'Oct 9, 2026',
                'publication' => 'Dock Line Magazine',
                'title' => 'When a Houston commercial roof is leaking, coat it or replace it',
                'url' => 'https://docklinemagazine.com/business/houston-commercial-roof-leak-coat-or-replace',
            ],
            [
                'date' => 'Oct 7, 2026',
                'publication' => 'Dock Line Magazine',
                'title' => 'What to do in the first two days after hail hits a north Houston roof',
                'url' => 'https://docklinemagazine.com/business/hail-damage-roof-tomball-woodlands-conroe',
            ],
            [
                'date' => 'Oct 2, 2026',
                'publication' => 'Dock Line Magazine',
                'title' => 'After Thursday night’s Houston storms, how to check a roof for leaks',
                'url' => 'https://docklinemagazine.com/community/houston-storm-roof-check-katy-cypress-woodlands',
            ],
        ];
    }

    /**
     * @return list<array{posted: string, theme: string, views: int, engagement: int}>
     */
    public function posts(): array
    {
        return [
            ['posted' => 'Dec 17', 'theme' => 'Central Texas mid-rise Carlisle roof replacement', 'views' => 1137, 'engagement' => 34],
            ['posted' => 'Dec 14', 'theme' => 'Storm damage, without the rush', 'views' => 961, 'engagement' => 26],
            ['posted' => 'Dec 12', 'theme' => 'What the commercial inspection found', 'views' => 153, 'engagement' => 4],
            ['posted' => 'Dec 2', 'theme' => 'Tomball porch roof slope', 'views' => 105, 'engagement' => 4],
            ['posted' => 'Nov 23', 'theme' => 'Commercial work while the building stays open', 'views' => 104, 'engagement' => 4],
        ];
    }

    /**
     * @return array{residential: array{count: int, metros: list<array{label: string, cities: list<array{city: string, url: string}>}>}, commercial: array{count: int, metros: list<array{label: string, cities: list<array{city: string, url: string}>}>}}
     */
    public function landings(): array
    {
        $labels = [
            'Houston' => 'Houston Metro',
            'Austin' => 'Austin Metro',
            'Dallas' => 'Dallas–Fort Worth',
            'Texas' => 'Texas',
        ];
        $order = ['Houston', 'Austin', 'Dallas', 'Texas'];

        $group = function (string $type, ?array $onlyMetros) use ($labels, $order): array {
            $cities = $this->cityRows($type);
            if ($onlyMetros !== null) {
                $cities = $cities->whereIn('metro', $onlyMetros)->values();
            }

            $metros = [];
            foreach ($order as $metro) {
                $items = $cities->where('metro', $metro)->values();
                if ($items->isEmpty()) {
                    continue;
                }
                $metros[] = [
                    'label' => $labels[$metro] ?? $metro,
                    'cities' => $items->map(fn (array $row) => [
                        'city' => $row['name'],
                        'url' => $row['url'],
                    ])->all(),
                ];
            }

            return [
                'count' => $cities->count(),
                'metros' => $metros,
            ];
        };

        return [
            'residential' => $group('residential', ['Houston', 'Texas']),
            'commercial' => $group('commercial', null),
        ];
    }

    /**
     * @return array{featured: list<array{name: string, url: string}>, all: list<array{name: string, url: string}>, count: int, linked: int}
     */
    public function listings(): array
    {
        $all = $this->directoryRows();
        $featuredNames = [
            'Google Business Profile', 'Apple', 'Bing', 'Yelp', 'Nextdoor',
            'Better Business Bureau', 'MapQuest', 'Yahoo!', 'Waze', 'Siri',
            'Amazon Alexa', 'TikTok', 'Gemini', 'OpenAI',
        ];

        $byName = [];
        foreach ($all as $row) {
            $byName[$row['name']] = $row;
        }

        $featured = [];
        foreach ($featuredNames as $name) {
            if (isset($byName[$name])) {
                $featured[] = $byName[$name];
            }
        }

        return [
            'featured' => $featured,
            'all' => $all,
            'count' => count($all),
            'linked' => count(array_filter($all, fn (array $row) => $row['url'] !== '')),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function charts(): array
    {
        return [
            'gsc' => [
                ['week' => 'Nov 15', 'clicks' => 0, 'impressions' => 231, 'position' => 39.2, 'ctr' => 0],
                ['week' => 'Nov 16', 'clicks' => 0, 'impressions' => 272, 'position' => 41.4, 'ctr' => 0],
                ['week' => 'Nov 17', 'clicks' => 2, 'impressions' => 241, 'position' => 32.3, 'ctr' => 0.83],
                ['week' => 'Nov 18', 'clicks' => 1, 'impressions' => 268, 'position' => 34, 'ctr' => 0.37],
                ['week' => 'Nov 19', 'clicks' => 1, 'impressions' => 243, 'position' => 30.1, 'ctr' => 0.41],
                ['week' => 'Nov 20', 'clicks' => 1, 'impressions' => 107, 'position' => 29.8, 'ctr' => 0.93],
                ['week' => 'Nov 21', 'clicks' => 1, 'impressions' => 120, 'position' => 35.1, 'ctr' => 0.83],
                ['week' => 'Nov 22', 'clicks' => 1, 'impressions' => 125, 'position' => 36.5, 'ctr' => 0.8],
                ['week' => 'Nov 23', 'clicks' => 0, 'impressions' => 152, 'position' => 30.9, 'ctr' => 0],
                ['week' => 'Nov 24', 'clicks' => 0, 'impressions' => 189, 'position' => 37.5, 'ctr' => 0],
                ['week' => 'Nov 25', 'clicks' => 0, 'impressions' => 154, 'position' => 37.0, 'ctr' => 0],
                ['week' => 'Nov 26', 'clicks' => 0, 'impressions' => 190, 'position' => 35.9, 'ctr' => 0],
                ['week' => 'Nov 27', 'clicks' => 0, 'impressions' => 197, 'position' => 31.5, 'ctr' => 0],
                ['week' => 'Nov 28', 'clicks' => 0, 'impressions' => 171, 'position' => 35.1, 'ctr' => 0],
                ['week' => 'Nov 29', 'clicks' => 0, 'impressions' => 167, 'position' => 37.1, 'ctr' => 0],
                ['week' => 'Nov 30', 'clicks' => 2, 'impressions' => 223, 'position' => 30.3, 'ctr' => 0.9],
                ['week' => 'Dec 1', 'clicks' => 3, 'impressions' => 411, 'position' => 28.4, 'ctr' => 0.73],
                ['week' => 'Dec 2', 'clicks' => 2, 'impressions' => 409, 'position' => 35.5, 'ctr' => 0.49],
                ['week' => 'Dec 3', 'clicks' => 2, 'impressions' => 457, 'position' => 33.4, 'ctr' => 0.44],
                ['week' => 'Dec 4', 'clicks' => 4, 'impressions' => 384, 'position' => 28.1, 'ctr' => 1.04],
                ['week' => 'Dec 5', 'clicks' => 0, 'impressions' => 330, 'position' => 32.4, 'ctr' => 0],
                ['week' => 'Dec 6', 'clicks' => 5, 'impressions' => 381, 'position' => 31.1, 'ctr' => 1.31],
                ['week' => 'Dec 7', 'clicks' => 1, 'impressions' => 527, 'position' => 28.9, 'ctr' => 0.19],
                ['week' => 'Dec 8', 'clicks' => 2, 'impressions' => 498, 'position' => 32.3, 'ctr' => 0.4],
                ['week' => 'Dec 9', 'clicks' => 2, 'impressions' => 523, 'position' => 31.3, 'ctr' => 0.38],
                ['week' => 'Dec 10', 'clicks' => 3, 'impressions' => 453, 'position' => 30.2, 'ctr' => 0.66],
                ['week' => 'Dec 11', 'clicks' => 2, 'impressions' => 369, 'position' => 32.6, 'ctr' => 0.54],
                ['week' => 'Dec 12', 'clicks' => 0, 'impressions' => 361, 'position' => 34.2, 'ctr' => 0],
                ['week' => 'Dec 13', 'clicks' => 0, 'impressions' => 532, 'position' => 32.9, 'ctr' => 0],
                ['week' => 'Dec 14', 'clicks' => 1, 'impressions' => 604, 'position' => 29.3, 'ctr' => 0.17],
                ['week' => 'Dec 15', 'clicks' => 7, 'impressions' => 433, 'position' => 31.2, 'ctr' => 1.62],
                ['week' => 'Dec 16', 'clicks' => 3, 'impressions' => 253, 'position' => 28.0, 'ctr' => 1.19],
                ['week' => 'Dec 17', 'clicks' => 0, 'impressions' => 248, 'position' => 31.0, 'ctr' => 0],
                ['week' => 'Dec 18', 'clicks' => 1, 'impressions' => 214, 'position' => 31.0, 'ctr' => 0.47],
            ],
            'genai' => [
                ['d' => 'Nov 15', 'c' => 0, 'i' => 9], ['d' => 'Nov 16', 'c' => 0, 'i' => 9],
                ['d' => 'Nov 17', 'c' => 0, 'i' => 9], ['d' => 'Nov 18', 'c' => 0, 'i' => 11],
                ['d' => 'Nov 19', 'c' => 0, 'i' => 16], ['d' => 'Nov 20', 'c' => 0, 'i' => 7],
                ['d' => 'Nov 21', 'c' => 0, 'i' => 12], ['d' => 'Nov 22', 'c' => 0, 'i' => 7],
                ['d' => 'Nov 23', 'c' => 0, 'i' => 8], ['d' => 'Nov 24', 'c' => 0, 'i' => 8],
                ['d' => 'Nov 25', 'c' => 0, 'i' => 8], ['d' => 'Nov 26', 'c' => 0, 'i' => 6],
                ['d' => 'Nov 27', 'c' => 0, 'i' => 0], ['d' => 'Nov 28', 'c' => 0, 'i' => 7],
                ['d' => 'Nov 29', 'c' => 0, 'i' => 6], ['d' => 'Nov 30', 'c' => 0, 'i' => 9],
                ['d' => 'Dec 1', 'c' => 0, 'i' => 16], ['d' => 'Dec 2', 'c' => 0, 'i' => 11],
                ['d' => 'Dec 3', 'c' => 0, 'i' => 11], ['d' => 'Dec 4', 'c' => 0, 'i' => 14],
                ['d' => 'Dec 5', 'c' => 0, 'i' => 7], ['d' => 'Dec 6', 'c' => 0, 'i' => 6],
                ['d' => 'Dec 7', 'c' => 0, 'i' => 21], ['d' => 'Dec 8', 'c' => 0, 'i' => 16],
                ['d' => 'Dec 9', 'c' => 0, 'i' => 23], ['d' => 'Dec 10', 'c' => 1, 'i' => 22],
                ['d' => 'Dec 11', 'c' => 0, 'i' => 21], ['d' => 'Dec 12', 'c' => 0, 'i' => 15],
                ['d' => 'Dec 13', 'c' => 0, 'i' => 16], ['d' => 'Dec 14', 'c' => 1, 'i' => 34],
                ['d' => 'Dec 15', 'c' => 0, 'i' => 30], ['d' => 'Dec 16', 'c' => 0, 'i' => 26],
                ['d' => 'Dec 17', 'c' => 0, 'i' => 14], ['d' => 'Dec 18', 'c' => 1, 'i' => 20],
            ],
            'ga' => [
                'labels' => ['Nov 15', 'Nov 16', 'Nov 17', 'Nov 18', 'Nov 19', 'Nov 20', 'Nov 21', 'Nov 22', 'Nov 23', 'Nov 24', 'Nov 25', 'Nov 26', 'Nov 27', 'Nov 28', 'Nov 29', 'Nov 30', 'Dec 1', 'Dec 2', 'Dec 3', 'Dec 4', 'Dec 5', 'Dec 6', 'Dec 7', 'Dec 8', 'Dec 9', 'Dec 10', 'Dec 11', 'Dec 12', 'Dec 13', 'Dec 14', 'Dec 15', 'Dec 16', 'Dec 17', 'Dec 18'],
                'current' => [11, 20, 6370, 27, 22, 5875, 6, 22, 5529, 32, 14, 5559, 46, 43, 5550, 25, 50, 5685, 55, 58, 5596, 20, 30, 6039, 50, 31, 5459, 12, 63, 5460, 145, 103, 96, 67],
                'previous' => [],
            ],
            'gbp' => [
                'actions' => [
                    'labels' => ['Search views', 'Maps views'],
                    'data' => [170, 141],
                ],
                'views' => [
                    'labels' => ['Search desktop 117', 'Maps desktop 88', 'Search mobile 53', 'Maps mobile 53'],
                    'data' => [117, 88, 53, 53],
                ],
            ],
            'sources' => [
                'labels' => ['t.co 57,536', 'Direct 1,049', 'Facebook paid 296', 'Google organic 100', 'Not set 23', 'Instagram paid 19'],
                'data' => [57536, 1049, 296, 100, 23, 19],
            ],
            'countries' => [
                'labels' => ['United States 40', 'Egypt 1', 'United Kingdom 1', 'Honduras 1', 'Morocco 1', 'Pakistan 1', 'Philippines 1', 'South Africa 1'],
                'data' => [40, 1, 1, 1, 1, 1, 1, 1],
            ],
            'facebook' => [
                ['d' => 'Nov 17', 'v' => 45], ['d' => 'Nov 19', 'v' => 29], ['d' => 'Nov 21', 'v' => 71],
                ['d' => 'Nov 23', 'v' => 104], ['d' => 'Nov 24', 'v' => 53], ['d' => 'Nov 26', 'v' => 36],
                ['d' => 'Nov 30', 'v' => 66], ['d' => 'Dec 2', 'v' => 105], ['d' => 'Dec 3', 'v' => 65],
                ['d' => 'Dec 7', 'v' => 52], ['d' => 'Dec 9', 'v' => 86], ['d' => 'Dec 12', 'v' => 153],
                ['d' => 'Dec 14', 'v' => 961], ['d' => 'Dec 15', 'v' => 52], ['d' => 'Dec 17', 'v' => 87],
                ['d' => 'Dec 17 pm', 'v' => 1137],
            ],
            'instagram' => [
                'labels' => ['Nov 17', 'Nov 19', 'Nov 21', 'Nov 23', 'Nov 24', 'Nov 26', 'Nov 30', 'Dec 2', 'Dec 3', 'Dec 7', 'Dec 9', 'Dec 12', 'Dec 14', 'Dec 15', 'Dec 17', 'Dec 17 pm'],
                'data' => [19, 10, 24, 42, 19, 21, 36, 18, 8, 13, 12, 23, 297, 12, 21, 101],
            ],
        ];
    }

    /**
     * @return Collection<int, array{name: string, metro: string, url: string}>
     */
    protected function cityRows(string $type): Collection
    {
        try {
            if (City::query()->where('type', $type)->exists()) {
                return City::query()
                    ->where('type', $type)
                    ->orderBy('name')
                    ->get()
                    ->map(fn (City $city) => [
                        'name' => $city->name,
                        'metro' => $city->metro,
                        'url' => url($city->path()),
                    ]);
            }
        } catch (\Throwable) {
            // Fall through to the landing-page JSON if the table is not ready.
        }

        return $this->citiesFromJson($type);
    }

    /**
     * @return Collection<int, array{name: string, metro: string, url: string}>
     */
    protected function citiesFromJson(string $type): Collection
    {
        $path = database_path('data/landing-pages.json');
        if (! is_file($path)) {
            $path = dirname(base_path()).'/report/data/landing-pages.json';
        }
        if (! is_file($path)) {
            return collect();
        }

        $data = json_decode((string) file_get_contents($path), true) ?: [];
        $houston = [
            'Houston', 'Pasadena', 'The Woodlands', 'Sugar Land', 'Conroe', 'Katy', 'Pearland',
            'League City', 'Missouri City', 'Baytown', 'Cypress', 'Spring', 'Tomball', 'Humble',
            'Richmond', 'Rosenberg', 'Friendswood', 'Alvin', 'Dickinson', 'Fulshear', 'Atascocita', 'Galveston',
        ];
        $austin = ['Austin', 'Round Rock', 'Georgetown', 'Cedar Park', 'Leander', 'Pflugerville', 'Manor', 'Kyle', 'Buda', 'Hutto', 'Lakeway'];

        return collect($data[$type] ?? [])->map(function (array $row) use ($houston, $austin) {
            $metro = 'Dallas';
            if (in_array($row['city'], $houston, true)) {
                $metro = 'Houston';
            } elseif (in_array($row['city'], $austin, true)) {
                $metro = 'Austin';
            } elseif (str_contains((string) $row['city'], 'statewide')) {
                $metro = 'Texas';
            }

            return [
                'name' => $row['city'],
                'metro' => $metro,
                'url' => $row['url'],
            ];
        })->values();
    }

    /**
     * @return list<array{name: string, url: string}>
     */
    protected function directoryRows(): array
    {
        $path = database_path('data/listings.json');
        if (! is_file($path)) {
            $path = dirname(base_path()).'/report/data/listings.json';
        }
        if (! is_file($path)) {
            return [];
        }

        $rows = json_decode((string) file_get_contents($path), true) ?: [];

        return array_map(function (array $row) {
            $url = trim((string) ($row['url'] ?? ''));
            if ($url !== '' && str_contains($url, 'yelp.com')) {
                $url = strtok($url, '?') ?: $url;
            }

            return [
                'name' => (string) $row['name'],
                'url' => $url,
            ];
        }, $rows);
    }
}
