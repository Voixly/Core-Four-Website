<?php

namespace App\Support;

use App\Models\City;
use Illuminate\Support\Collection;

class PerformanceReport
{
    public string $title = 'Performance report 2026';

    public string $window = 'Nov 15 – Dec 18, 2026';

    public string $gbpWindow = 'Oct 19 – Nov 13, 2026';

    public string $gaWindow = 'Nov 15 – Dec 18, 2026';

    public string $ytd = 'Search and analytics through Dec 18, 2026';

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
            ['posted' => 'Oct 30', 'theme' => 'A commercial roof as a long-term property asset', 'views' => 347, 'engagement' => 8],
            ['posted' => 'Oct 25', 'theme' => 'How a commercial repair meets the existing roof', 'views' => 112, 'engagement' => 1],
            ['posted' => 'Oct 21', 'theme' => 'What sits under a residential roof', 'views' => 104, 'engagement' => 3],
            ['posted' => 'Oct 28', 'theme' => 'Checking a roof after severe weather', 'views' => 79, 'engagement' => 2],
            ['posted' => 'Oct 23', 'theme' => 'Roofing an outdoor structure', 'views' => 78, 'engagement' => 4],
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
            'ga' => [
                'labels' => ['Nov 15', 'Nov 16', 'Nov 17', 'Nov 18', 'Nov 19', 'Nov 20', 'Nov 21', 'Nov 22', 'Nov 23', 'Nov 24', 'Nov 25', 'Nov 26', 'Nov 27', 'Nov 28', 'Nov 29', 'Nov 30', 'Dec 1', 'Dec 2', 'Dec 3', 'Dec 4', 'Dec 5', 'Dec 6', 'Dec 7', 'Dec 8', 'Dec 9', 'Dec 10', 'Dec 11', 'Dec 12', 'Dec 13', 'Dec 14', 'Dec 15', 'Dec 16', 'Dec 17', 'Dec 18'],
                'current' => [11, 20, 6370, 27, 22, 5875, 6, 22, 5529, 32, 14, 5559, 46, 43, 5550, 25, 50, 5685, 55, 58, 5596, 20, 30, 6039, 50, 31, 5459, 12, 63, 5460, 145, 103, 96, 67],
                'previous' => [],
            ],
            'gbp' => [
                'actions' => [
                    'labels' => ['Directions', 'Website', 'Calls', 'Messages'],
                    'data' => [51, 26, 5, 0],
                ],
                'views' => [
                    'labels' => ['Maps desktop 82', 'Search mobile 53', 'Maps mobile 38', 'Search desktop 34'],
                    'data' => [82, 53, 38, 34],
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
                ['d' => 'Oct 19', 'v' => 70], ['d' => 'Oct 21', 'v' => 104], ['d' => 'Oct 23', 'v' => 78],
                ['d' => 'Oct 25', 'v' => 112], ['d' => 'Oct 28', 'v' => 79], ['d' => 'Oct 30', 'v' => 347],
                ['d' => 'Nov 4', 'v' => 75], ['d' => 'Nov 6', 'v' => 63], ['d' => 'Nov 7', 'v' => 66],
                ['d' => 'Nov 9', 'v' => 70], ['d' => 'Nov 11', 'v' => 31], ['d' => 'Nov 14', 'v' => 27],
            ],
            'instagram' => [
                'labels' => ['Oct 19', 'Oct 21', 'Oct 23', 'Oct 25', 'Oct 28', 'Oct 30', 'Nov 4', 'Nov 6', 'Nov 7', 'Nov 9', 'Nov 11', 'Nov 14'],
                'data' => [35, 24, 31, 32, 12, 199, 10, 18, 19, 17, 125, 7],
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
