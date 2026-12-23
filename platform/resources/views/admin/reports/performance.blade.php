@extends('layouts.admin')
@section('title', 'Performance report')
@section('meta', $perf['meta']['ytd'].' · Confidential client report')
@section('actions')
    <a class="btn" href="{{ route('admin.reports.pdf', $report->slug) }}"><i class="fas fa-file-arrow-down"></i> Download PDF</a>
@endsection

@section('content')
@php
    $sections = [
        'gains' => 'Gains',
        'gbp' => 'GBP',
        'website' => 'Website',
        'facebook' => 'Social',
        'search' => 'Search',
        'keywords' => 'Keywords',
        'press' => 'Press',
        'outlook' => 'Outlook',
        'landings' => 'Landings',
        'listings' => 'Listings',
    ];
    $section = array_key_exists((string) request('section'), $sections) ? request('section') : 'gains';
    $sectionUrl = fn ($key) => route('admin.reports.show', ['slug' => 'performance', 'section' => $key]);
@endphp
<div class="perf is-paged">
    <div class="perf-hero">
        <p class="perf-kicker">Prepared {{ $perf['meta']['prepared'] }} · Tomball HQ</p>
        <h2>Latest window digital growth</h2>
        <p>Website, Google Business, search, and Meta social reach for Tomball &amp; Greater Houston — the same areas as the original client report.</p>
    </div>

    <nav class="perf-nav" aria-label="Report sections">
        @foreach($sections as $key => $label)
            <a class="{{ $section === $key ? 'is-on' : '' }}" href="{{ $sectionUrl($key) }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('admin.ads') }}">Ads</a>
        <a href="{{ route('admin.reviews.index') }}">Reviews</a>
    </nav>

    <section class="perf-section {{ $section === 'gains' ? 'is-on' : '' }}" id="gains">
        <p class="perf-kicker">Executive summary</p>
        <h2>What we’ve gained this year</h2>
        <p class="perf-lead">Since analytics and local optimization went live mid-May, Core Four Roofing built a measurable digital footprint — across Maps, Search, the website, and Facebook brand discovery.</p>
        <div class="perf-gains">
            <article class="perf-gain">
                <span>Facebook post views</span>
                <b>3,102</b>
                <em>16 posts · 132 clicks</em>
                <small>Nov 15 – Dec 18 · Meta post export</small>
            </article>
            <article class="perf-gain">
                <span>Website visitors gained</span>
                <b data-count="58129">58,129</b>
                <em>56,686 active users first arrived from t.co</em>
                <small>Active users · Nov 15 – Dec 18</small>
            </article>
            <article class="perf-gain">
                <span>GBP interactions</span>
                <b data-count="64">64</b>
                <em>311 profile views</em>
                <small>Nov 14 – Dec 17 · down 18% vs last year</small>
            </article>
            <article class="perf-gain">
                <span>Brand query clicks</span>
                <b>17</b>
                <em>−50% vs Oct 19 – Nov 14</em>
                <small>“core four roofing” · Nov 15 – Dec 18</small>
            </article>
        </div>
        <div class="perf-callout">
            <strong>Client takeaway:</strong>
            Search impressions rose 15% and clicks fell 24%. The homepage still takes most of the clicks. Analytics cooled, and about 98% of sessions still came from t.co. Facebook views on the new posts rose to 3,102. The listing was viewed 311 times, and 64 people interacted with it.
        </div>
        <div class="perf-stories">
            <article>
                <h3>Social discovery</h3>
                <p><strong>3,102</strong> Facebook views and <strong>132 clicks</strong> across 16 posts. That is up from 1,382 views and 29 clicks on the Oct 19 – Nov 14 posts in this same export. Instagram rose to <strong>676 views</strong>.</p>
            </article>
            <article>
                <h3>Local presence</h3>
                <p>From Nov 14 to Dec 17 the Tomball listing was viewed <strong>311 times, up 8%</strong> from the same dates last year. <strong>64 people interacted, down 18%</strong>. Maps views rose 34%, led by desktop.</p>
            </article>
            <article>
                <h3>Brand ownership</h3>
                <p><em>core four roofing</em> led search with <strong>17 clicks, down from 34</strong>. The average position for that query moved from <strong>3.3 to 1.2</strong>.</p>
            </article>
        </div>
    </section>

    <section class="perf-section {{ $section === 'gbp' ? 'is-on' : '' }}" id="gbp">
        <p class="perf-kicker">Google Business Profile</p>
        <h2>More people saw it. Fewer of them acted.</h2>
        <p class="perf-lead">From Nov 14 to Dec 17 the Tomball profile was viewed <strong>311 times, up 8%</strong> from the same dates last year. <strong>64 people interacted, down 18%</strong> from last year — about 1 in 5 viewers. Search views were <strong>170, down 7%</strong> from 182. Maps views were <strong>141, up 34%</strong> from 105. This insights screen shows views and total interactions. It does not show the split of calls, directions, and website clicks.</p>
        <div class="perf-compare">
            <div><span>Profile views</span><b>311</b><em>↑ 8% vs last year · Nov 14 – Dec 17</em></div>
            <div><span>People who acted</span><b>64</b><em>↓ 18% vs last year · about 1 in 5 viewers</em></div>
            <div><span>Maps views</span><b>141</b><em>↑ 34% · 88 of them on desktop</em></div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Where views came from</h3>
                <p class="perf-sub">{{ $perf['meta']['gbp_window'] }} · 311 views · Source: Business Profile</p>
                <div class="perf-chart tall"><canvas id="gbpChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>Search and Maps</h3>
                <p class="perf-sub">Compared with the same dates last year</p>
                <div class="perf-metrics">
                    <div><span>Search views</span><strong>170 <small>↓ 7% from 182</small></strong></div>
                    <div><span>Maps views</span><strong>141 <small>↑ 34% from 105</small></strong></div>
                    <div><span>Interactions</span><strong>64 <small>↓ 18%</small></strong></div>
                    <div><span>Actions per 100 views</span><strong>21</strong></div>
                </div>
            </div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Views by device</h3>
                <p class="perf-sub">311 views · Search 170 · Maps 141</p>
                <div class="perf-chart"><canvas id="gbpViewsMixChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>Discovery mix</h3>
                <p class="perf-sub">Change versus the same dates last year</p>
                <div class="perf-metrics">
                    <div><span>Search · Desktop</span><strong>117 <small>↓ 1%</small></strong></div>
                    <div><span>Maps · Desktop</span><strong>88 <small>↑ 138%</small></strong></div>
                    <div><span>Search · Mobile</span><strong>53 <small>↓ 17%</small></strong></div>
                    <div><span>Maps · Mobile</span><strong>53 <small>↓ 22%</small></strong></div>
                    <div><span>Maps, desktop and mobile</span><strong>141 <small>↑ 34% · 45% of views</small></strong></div>
                </div>
            </div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>The rating</h3>
                <p class="perf-sub">Shown on the profile · this window’s insights card is separate</p>
                <div class="perf-metrics">
                    <div><span>Profile rating</span><strong>4.9 <small>108 reviews</small></strong></div>
                    <div><span>New reviews</span><strong>9+ <small>on the profile</small></strong></div>
                    <div><span>Insights card rating</span><strong>0 <small>this window only · profile stays 4.9</small></strong></div>
                </div>
            </div>
            <div class="panel">
                <h3>What this means</h3>
                <p class="perf-sub">A larger audience did less with the listing</p>
                <div class="perf-callout" style="margin-top:0.25rem">
                    <strong>Client takeaway:</strong>
                    Views rose 8% from last year, and interactions fell 18%. About 1 in 5 people who saw the profile interacted. Maps views rose 34%, almost entirely because desktop Maps jumped 138%. Search views slipped 7%. The profile shows 4.9 from 108 reviews.
                </div>
            </div>
        </div>
    </section>

    <section class="perf-section {{ $section === 'website' ? 'is-on' : '' }}" id="website">
        <p class="perf-kicker">Website · Google Analytics 4</p>
        <h2>Still a spike, mostly from t.co</h2>
        <p class="perf-lead">From Nov 15 to Dec 18, Analytics recorded <strong>58,129 active users</strong>, <strong>67,333 new users</strong>, and <strong>58,911 sessions</strong>. <strong>57,536 sessions — about 98% — came from t.co</strong>, the Twitter link shortener. Average engagement was <strong>2.2 seconds</strong>. Direct sessions were <strong>1,049</strong>, up from 717. Google organic was <strong>100</strong>, up from 88. Paid Facebook sent 296 sessions.</p>
        <div class="perf-compare">
            <div><span>Active users</span><b>58,129</b><em>Nov 15 – Dec 18 · down 31%</em></div>
            <div><span>Sessions from t.co</span><b>57,536</b><em>About 98% of 58,911 sessions</em></div>
            <div><span>Avg. engagement</span><b>2.2s</b><em>Per active user</em></div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Active users · this window</h3>
                <p class="perf-sub">{{ $perf['meta']['ga_window'] }} · daily active users · Source: GA4</p>
                <div class="perf-chart tall"><canvas id="gaChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>This window</h3>
                <p class="perf-sub">{{ $perf['meta']['ga_window'] }} · Source: GA4 snapshot</p>
                <div class="perf-metrics">
                    <div><span>Active users</span><strong>58,129</strong></div>
                    <div><span>New users</span><strong>67,333</strong></div>
                    <div><span>Sessions</span><strong>58,911</strong></div>
                    <div><span>Active users first from t.co</span><strong>56,686</strong></div>
                    <div><span>Prior window active users</span><strong>84,811 <small>Oct 19 – Nov 14</small></strong></div>
                </div>
                <div class="perf-callout" style="margin-top:1.1rem">
                    <strong>Read this carefully:</strong>
                    The volume is still not a wave of homeowners. t.co sent about 98% of the sessions, and the average visit lasted about 2.2 seconds. Key events are still 0. Daily users jumped above 5,000 on the t.co days, then sat in the teens to low hundreds otherwise. Dec 15 reached 145.
                </div>
            </div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>How people arrived</h3>
                <p class="perf-sub">Sessions by source / medium · {{ $perf['meta']['ga_window'] }}</p>
                <div class="perf-chart"><canvas id="gaSourceChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>Channel mix</h3>
                <p class="perf-sub">58,911 sessions · Source: GA4</p>
                <div class="perf-metrics">
                    <div><span>t.co / referral</span><strong>57,536 <small>Twitter links</small></strong></div>
                    <div><span>Direct</span><strong>1,049 <small>was 717</small></strong></div>
                    <div><span>Facebook paid</span><strong>296 <small>new this window</small></strong></div>
                    <div><span>Google organic</span><strong>100 <small>was 88</small></strong></div>
                    <div><span>Bing organic</span><strong>10 <small>was 16</small></strong></div>
                    <div><span>Key events tracked</span><strong>0</strong></div>
                </div>
            </div>
        </div>
    </section>

    <section class="perf-section {{ $section === 'facebook' ? 'is-on' : '' }}" id="facebook">
        <p class="perf-kicker">Facebook &amp; Instagram · Meta</p>
        <h2>Sixteen posts, two jobs out in front</h2>
        <p class="perf-lead">From Nov 15 to Dec 18, Core Four published <strong>16 Facebook posts</strong> with <strong>3,102 views</strong>, <strong>1,604 viewers</strong>, and <strong>132 clicks</strong>. In this same export, the Oct 19 – Nov 14 posts now show 1,382 views, 733 viewers, and 29 clicks. Those earlier posts were first reported at 1,122 views; lifetime counts kept growing after that report. The Dec 17 Central Texas mid-rise post and the Dec 14 storm post did the heavy lifting. The last post in the export is Dec 17.</p>
        <div class="perf-compare">
            <div><span>Post views</span><b>3,102</b><em>16 photo posts · Nov 15 – Dec 18</em></div>
            <div><span>Viewers</span><b>1,604</b><em>Lifetime viewers on those posts</em></div>
            <div><span>Clicks on posts</span><b>132</b><em>69 of them on the Dec 17 mid-rise post</em></div>
        </div>
        <div class="perf-callout">
            <strong>Why this matters:</strong>
            The page kept a photo cadence of about every other day. The Dec 17 mid-rise post earned 1,137 views. The Dec 14 storm post earned 961. Every other post in the window stayed at 153 views or fewer.
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Views by post</h3>
                <p class="perf-sub">Nov 15 – Dec 18 · Lifetime views · Source: Meta post export</p>
                <div class="perf-chart tall"><canvas id="fbViewsChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>Latest window snapshot</h3>
                <p class="perf-sub">Facebook posts published Nov 15 – Dec 18</p>
                <div class="perf-metrics">
                    <div><span>Posts published</span><strong>16</strong></div>
                    <div><span>Post viewers</span><strong>1,604</strong></div>
                    <div><span>Reactions</span><strong>79</strong></div>
                    <div><span>Comments</span><strong>6</strong></div>
                    <div><span>Shares</span><strong>10</strong></div>
                </div>
            </div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Engagement mix</h3>
                <p class="perf-sub">Nov 15 – Dec 18 Facebook posts</p>
                <div class="perf-metrics">
                    <div><span>Reactions</span><strong>79</strong></div>
                    <div><span>Comments</span><strong>6</strong></div>
                    <div><span>Shares</span><strong>10</strong></div>
                    <div><span>Link / photo clicks</span><strong>132</strong></div>
                    <div><span>Prior window post views</span><strong>1,382 <small>Oct 19 – Nov 14, this export</small></strong></div>
                </div>
            </div>
            <div class="panel">
                <h3>Top posts this window</h3>
                <p class="perf-sub">Engagement is reactions, comments, and shares</p>
                <table>
                    <tr><th>Posted</th><th>Theme</th><th>Views</th><th>Eng.</th></tr>
                    @foreach($perf['posts'] as $post)
                        <tr>
                            <td>{{ $post['posted'] }}</td>
                            <td>{{ $post['theme'] }}</td>
                            <td>{{ number_format($post['views']) }}</td>
                            <td>{{ $post['engagement'] }}</td>
                        </tr>
                    @endforeach
                </table>
                <div class="perf-callout" style="margin-top:1.1rem">
                    <strong>Content win:</strong>
                    The Dec 17 mid-rise post is the standout — 1,137 views and 69 clicks. The Dec 14 storm post was next, at 961 views and 26 clicks.
                </div>
            </div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Instagram · same window</h3>
                <p class="perf-sub">Nov 15 – Dec 18 · 16 posts · Source: Meta IG insights</p>
                <div class="perf-chart"><canvas id="igReachChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>Instagram snapshot</h3>
                <p class="perf-sub">Cross-posted project content picking up a second audience</p>
                <div class="perf-metrics">
                    <div><span>IG views</span><strong>676</strong></div>
                    <div><span>IG reach</span><strong>375</strong></div>
                    <div><span>Likes</span><strong>49</strong></div>
                    <div><span>Comments</span><strong>8</strong></div>
                    <div><span>Top IG post</span><strong>297 <small>Dec 14 storm carousel</small></strong></div>
                </div>
            </div>
        </div>
        <div class="perf-stories">
            <article>
                <h3>YTD awareness</h3>
                <p>Through Sep 21 the page total stood at <strong>35.1K</strong> views. This export is lifetime views on the 16 new posts, <strong>3,102</strong>, not a new page-wide year-to-date.</p>
            </article>
            <article>
                <h3>Clicks, not just likes</h3>
                <p><strong>132 clicks</strong> beat the 79 reactions. Sixty-nine of those clicks sat on the Dec 17 mid-rise post, and 26 sat on the Dec 14 storm post.</p>
            </article>
            <article>
                <h3>Photos still win</h3>
                <p>All 16 Facebook posts were photos. The matching Instagram posts added 676 views, led by the Dec 14 storm carousel at 297. The Dec 17 mid-rise carousel was next, at 101.</p>
            </article>
        </div>
    </section>

    <section class="perf-section {{ $section === 'search' ? 'is-on' : '' }}" id="search">
        <p class="perf-kicker">Google Search Console</p>
        <h2>Impressions up. Clicks slipped. The homepage still takes the click.</h2>
        <p class="perf-lead">Final Search Console data runs Nov 15 – Dec 18. It shows <strong>47 clicks, down 24%</strong> from 62, and <strong>10,437 impressions, up 15%</strong> from 9,097. That is about <strong>307 impressions a day</strong> and <strong>1.4 clicks a day</strong>. Average position improved from 33.7 to 32.3. <em>core four roofing</em> accounted for <strong>17</strong> of the clicks, down from 34.</p>
        <div class="perf-compare">
            <div><span>Impressions</span><b>10,437</b><em>↑ 15% vs Oct 19 – Nov 14</em></div>
            <div><span>Clicks</span><b>47</b><em>↓ 24% · about 1.4 a day</em></div>
            <div><span>Homepage clicks</span><b>39</b><em>38 on the main URL · 1 on www</em></div>
        </div>
        <div class="perf-tabs" role="tablist" aria-label="Search charts">
            <button class="perf-tab active" type="button" data-gsc="position">Avg. position</button>
            <button class="perf-tab" type="button" data-gsc="ctr">CTR</button>
            <button class="perf-tab" type="button" data-gsc="clicks">Clicks</button>
            <button class="perf-tab" type="button" data-gsc="impressions">Impressions</button>
        </div>
        <div class="panel">
            <h3 id="gscTitle">Daily average position</h3>
            <p class="perf-sub" id="gscSub">Nov 15 – Dec 18, 2026 · final data · Source: Google Search Console</p>
            <div class="perf-chart tall"><canvas id="gscChart"></canvas></div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Latest window snapshot</h3>
                <p class="perf-sub">Nov 15 – Dec 18 · domain property · final data</p>
                <div class="perf-metrics">
                    <div><span>Clicks</span><strong>47 <small>↓ 24%</small></strong></div>
                    <div><span>Impressions</span><strong>10,437 <small>↑ 15%</small></strong></div>
                    <div><span>Brand query clicks</span><strong>17 <small>↓ 50%</small></strong></div>
                    <div><span>Image search</span><strong>0 clicks <small>380 impressions</small></strong></div>
                    <div><span>Generative AI</span><strong>3 clicks <small>455 impressions</small></strong></div>
                    <div><span>Prior window clicks</span><strong>62 <small>Oct 19 – Nov 14</small></strong></div>
                </div>
            </div>
            <div class="panel">
                <h3>Where the clicks came from</h3>
                <p class="perf-sub">Clicks by country · Nov 15 – Dec 18 · 47 clicks</p>
                <div class="perf-chart"><canvas id="deviceChart"></canvas></div>
            </div>
        </div>
        <div class="perf-split">
            <div class="panel">
                <h3>Generative AI features</h3>
                <p class="perf-sub">Nov 15 – Dec 18 · AI Overviews and AI Mode · Source: Search Console</p>
                <div class="perf-chart"><canvas id="genaiChart"></canvas></div>
            </div>
            <div class="panel">
                <h3>Generative AI snapshot</h3>
                <p class="perf-sub">Already counted in the 47 clicks and 10,437 impressions above</p>
                <div class="perf-metrics">
                    <div><span>Impressions</span><strong>455 <small>↑ 53% vs 297</small></strong></div>
                    <div><span>Clicks</span><strong>3 <small>↓ 50% vs 6</small></strong></div>
                    <div><span>CTR</span><strong>0.66% <small>prior window 2.02%</small></strong></div>
                    <div><span>Desktop / mobile / tablet</span><strong>326 / 126 / 3</strong></div>
                    <div><span>United States</span><strong>2 clicks <small>428 impressions</small></strong></div>
                    <div><span>Multimodal generative AI</span><strong>1 click <small>28 impressions</small></strong></div>
                </div>
            </div>
        </div>
        <div class="perf-callout">
            <strong>Generative AI:</strong>
            Search Console’s generative AI report covers AI Overviews and AI Mode together. From Nov 15 to Dec 18 those features showed Core Four 455 times and sent 3 clicks. That is about 4% of search impressions and 3 of the 47 clicks. The prior window, Oct 19 – Nov 14, had 297 generative AI impressions and 6 clicks. Google does not break this report out by query or average position. Discover generative AI had no impressions. The three web clicks landed on the homepage, the Tomball residential page, and the golf-ball hail post.
        </div>
        <div class="panel">
            <h3>Pages shown in generative AI features</h3>
            <p class="perf-sub">Highest impression pages · Nov 15 – Dec 18 · page totals can differ from the property total</p>
            <table>
                <tr><th>Page</th><th>Clicks</th><th>Impressions</th></tr>
                <tr><td>/</td><td>1</td><td>181</td></tr>
                <tr><td>/a-roof-wedge-for-ponding-in-houston/</td><td>0</td><td>57</td></tr>
                <tr><td>/matching-shingles-after-a-repair/</td><td>0</td><td>31</td></tr>
                <tr><td>/residential-roofing/roof-inspections/</td><td>0</td><td>29</td></tr>
                <tr><td>/storm-emergency/</td><td>0</td><td>29</td></tr>
                <tr><td>/starter-shingles-and-wind/</td><td>0</td><td>20</td></tr>
                <tr><td>/about-core-four-roofing/</td><td>0</td><td>17</td></tr>
                <tr><td>/a-sagging-ridge-on-the-house/</td><td>0</td><td>16</td></tr>
                <tr><td>/residential-roofing-in-tomball-tx/</td><td>1</td><td>14</td></tr>
                <tr><td>/golf-ball-hail-from-katy-to-tomball/</td><td>1</td><td>2</td></tr>
            </table>
        </div>
    </section>

    <section class="perf-section {{ $section === 'keywords' ? 'is-on' : '' }}" id="keywords">
        <p class="perf-kicker">Queries &amp; pages</p>
        <h2>The brand query, then the homepage</h2>
        <p class="perf-lead">Search Console attached 19 of the 47 clicks to a query. <em>core four roofing</em> led with 17. The other two named queries were <em>roofing in austin tx</em> and <em>tile roof repairs</em>, one click each. The homepage addresses took 39 clicks. Tomball, the sagging-ridge post, About, the golf-ball hail post, tile roofs, service areas, and the flat-roof lifespan post also recorded a click.</p>
        <div class="perf-split">
            <div class="panel">
                <h3>Top search queries</h3>
                <p class="perf-sub">{{ $perf['meta']['window'] }} · Google Search Console</p>
                <table>
                    <tr><th>Query</th><th>Clicks</th><th>Vs Oct 19 – Nov 14</th></tr>
                    @foreach($perf['queries'] as $query)
                        <tr>
                            <td>{{ $query['query'] }}</td>
                            <td>{{ $query['clicks'] }}</td>
                            <td>{{ $query['change'] }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
            <div class="panel">
                <h3>Top landing pages</h3>
                <p class="perf-sub">Highest click &amp; impression pages this window</p>
                <table>
                    <tr><th>Page</th><th>Clicks</th><th>Vs Oct 19 – Nov 14</th></tr>
                    @foreach($perf['pages'] as $page)
                        <tr>
                            <td>{{ $page['page'] }}</td>
                            <td>{{ $page['clicks'] }}</td>
                            <td>{{ $page['change'] }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </section>

    <section class="perf-section {{ $section === 'press' ? 'is-on' : '' }}" id="press">
        <p class="perf-kicker">Press</p>
        <h2>Eight articles name Core Four</h2>
        <p class="perf-lead">A new Texas Gazette partner article ran Dec 4. Two Gazette pieces from Oct 19 were updated Nov 25 and Nov 26. Five Dock Line Magazine stories from Oct 2 to Oct 13 still name Core Four. Each link opens the story.</p>
        <div class="panel">
            <table>
                <tr><th>Date</th><th>Publication</th><th>Article</th><th></th></tr>
                @foreach($perf['press'] as $story)
                    <tr>
                        <td>{{ $story['date'] }}</td>
                        <td>{{ $story['publication'] }}</td>
                        <td>{{ $story['title'] }}</td>
                        <td><a href="{{ $story['url'] }}" target="_blank" rel="noopener">Read</a></td>
                    </tr>
                @endforeach
            </table>
        </div>
    </section>

    <section class="perf-section {{ $section === 'outlook' ? 'is-on' : '' }}" id="outlook">
        <p class="perf-kicker">Forward look</p>
        <h2>Keep the momentum</h2>
        <p class="perf-lead">The foundation is in place. The gains below are the clearest proof points to carry into the next stretch — and the opportunities that will multiply them.</p>
        <div class="perf-stories">
            <article>
                <h3>Double down on Maps</h3>
                <p>Maps accounts for 141 of 311 listing views in this window, up 34% from last year, and desktop Maps rose 138%. Photos, posts, and review replies are what keep that path full.</p>
            </article>
            <article>
                <h3>Activate city landings</h3>
                <p>{{ $perf['landings']['residential']['count'] + $perf['landings']['commercial']['count'] }} residential and commercial city pages are live. Next: internal links, GBP area posts, and local content so each market starts ranking.</p>
            </article>
            <article>
                <h3>Track conversions</h3>
                <p>Key events in GA4 are still at zero. Wiring form submits and call clicks will show not just traffic gained — but leads gained.</p>
            </article>
        </div>
        <div class="perf-callout">
            <strong>Next move:</strong>
            Paid residential leads for tile, stone-coated steel, metal, and slate homeowners are on the <a href="{{ route('admin.ads') }}">ads plan</a>. The listing is 4.9 from 108 reviews. Asking every finished job for a review is on <a href="{{ route('admin.reviews.index') }}">Review Shield</a>.
        </div>
    </section>

    <section class="perf-section {{ $section === 'landings' ? 'is-on' : '' }}" id="landings">
        <p class="perf-kicker">Local SEO expansion</p>
        <h2>Growing residential &amp; commercial landing pages</h2>
        <p class="perf-lead">We’ve published <strong>{{ $perf['landings']['residential']['count'] + $perf['landings']['commercial']['count'] }} city landing pages</strong> — {{ $perf['landings']['residential']['count'] }} residential in Houston metro and {{ $perf['landings']['commercial']['count'] }} commercial across Houston, Austin, and Dallas–Fort Worth — so Core Four Roofing can rank for local “roofing near me” demand in every priority market.</p>
        <div class="perf-compare">
            <div><span>Residential landings</span><b>{{ $perf['landings']['residential']['count'] }}</b><em>Houston metro · live list, Dec 20, 2026</em></div>
            <div><span>Commercial landings</span><b>{{ $perf['landings']['commercial']['count'] }}</b><em>Houston · Austin · DFW · live list, Dec 20, 2026</em></div>
            <div><span>Texas markets covered</span><b>3</b><em>Houston · Austin · DFW metros</em></div>
        </div>
        <div class="perf-callout">
            <strong>Growth play:</strong>
            These pages are the foundation for local search scale — each city URL targets homeowners and property managers searching in that market. Click any city to open the live page.
        </div>
        <div class="perf-landings">
            @foreach(['residential' => 'Residential landing pages', 'commercial' => 'Commercial landing pages'] as $type => $title)
                <div class="panel">
                    <h3>{{ $title }}</h3>
                    <p class="perf-sub">{{ $perf['landings'][$type]['count'] }} live city pages</p>
                    @foreach($perf['landings'][$type]['metros'] as $metro)
                        <div class="perf-metro">
                            <div class="perf-metro-label">{{ $metro['label'] }}</div>
                            <div class="perf-chips">
                                @foreach($metro['cities'] as $city)
                                    <a href="{{ $city['url'] }}" target="_blank" rel="noopener noreferrer">{{ $city['city'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    <section class="perf-section {{ $section === 'listings' ? 'is-on' : '' }}" id="listings">
        <p class="perf-kicker">Citation footprint</p>
        <h2>Business listings are live across the web</h2>
        <p class="perf-lead">The Tomball HQ listing — 22955 Texas 249 Ste 26, (281) 541-0027 — is <strong>connected on {{ $perf['listings']['count'] }} directories</strong>, including Google, Apple, Bing, Yelp, Nextdoor, MapQuest, and BBB. That’s NAP consistency at scale so customers find the same name, address, and phone wherever they search.</p>
        <div class="perf-compare">
            <div><span>Directories connected</span><b>{{ $perf['listings']['count'] }}</b><em>Active listings · Dec 20, 2026</em></div>
            <div><span>Public listing links</span><b>{{ $perf['listings']['linked'] }}</b><em>Click any chip with a link to open</em></div>
            <div><span>Location published</span><b>1</b><em>Tomball HQ on every connected directory</em></div>
        </div>
        <div class="perf-callout">
            <strong>Why this matters:</strong>
            Search engines and AI assistants pull from this network. A connected listing on Apple, Bing, Yelp, and Google is how Core Four shows up in Maps, Siri, Alexa, and local pack results — not just on the website.
        </div>
        <div class="panel">
            <h3>Priority directories</h3>
            <p class="perf-sub">The platforms customers actually open</p>
            <div class="perf-chips">
                @foreach($perf['listings']['featured'] as $listing)
                    @if($listing['url'])
                        <a href="{{ $listing['url'] }}" target="_blank" rel="noopener noreferrer">{{ $listing['name'] }}</a>
                    @else
                        <span>{{ $listing['name'] }}</span>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="panel">
            <h3>All connected listings</h3>
            <p class="perf-sub">{{ $perf['listings']['count'] }} live · same NAP everywhere</p>
            <div class="perf-chips">
                @foreach($perf['listings']['all'] as $listing)
                    @if($listing['url'])
                        <a href="{{ $listing['url'] }}" target="_blank" rel="noopener noreferrer">{{ $listing['name'] }}</a>
                    @else
                        <span>{{ $listing['name'] }}</span>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    @include('admin.partials.section-pager', ['sections' => $sections, 'section' => $section, 'url' => $sectionUrl])
    <p class="perf-foot">Core Four Roofing · Confidential client performance report · Prepared {{ $perf['meta']['prepared'] }}<br>Sources: Google Analytics 4 · Google Search Console · Google Business Profile · Meta · Directory listings (Yext)</p>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const data = @json($perf['charts']);
const ink = '#101015';
const brand = '#144b24';
const brandMid = '#269a47';
const lime = '#bfe866';
const muted = '#45664f';

Chart.defaults.font.family = 'Poppins, sans-serif';
Chart.defaults.color = muted;
Chart.defaults.borderColor = 'rgba(219,215,207,0.9)';

function chartCanvas(id) {
  const el = document.getElementById(id);
  if (!el) return null;
  const section = el.closest('.perf-section');
  if (section && !section.classList.contains('is-on')) return null;
  return el;
}

function lineOpts(yTitle, reverse = false) {
  return {
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { display: false },
      tooltip: { backgroundColor: ink, titleFont: { weight: '600' }, padding: 10, cornerRadius: 8 }
    },
    scales: {
      x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
      y: {
        reverse,
        title: { display: true, text: yTitle, color: muted, font: { size: 11, weight: '600' } },
        grid: { color: 'rgba(219,215,207,0.7)' },
        ticks: { precision: 0 }
      }
    }
  };
}

if (chartCanvas('gbpChart')) new Chart(chartCanvas('gbpChart'), {
  type: 'bar',
  data: {
    labels: data.gbp.actions.labels,
    datasets: [
      { label: 'Views', data: data.gbp.actions.data, backgroundColor: [brand, brandMid, lime, '#45664f'], borderRadius: 6, maxBarThickness: 72 }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { display: false } },
      y: { title: { display: true, text: 'Views', color: muted, font: { size: 11, weight: '600' } }, grid: { color: 'rgba(219,215,207,0.7)' }, ticks: { precision: 0 } }
    }
  }
});

if (chartCanvas('gbpViewsMixChart')) new Chart(chartCanvas('gbpViewsMixChart'), {
  type: 'doughnut',
  data: { labels: data.gbp.views.labels, datasets: [{ data: data.gbp.views.data, backgroundColor: [brand, brandMid, lime, '#45664f'], borderWidth: 0 }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, font: { size: 11 } } } }, cutout: '58%' }
});

if (chartCanvas('gaChart')) new Chart(chartCanvas('gaChart'), {
  type: 'line',
  data: {
    labels: data.ga.labels,
    datasets: [
      { label: 'Nov 15 – Dec 18', data: data.ga.current, borderColor: brand, backgroundColor: 'rgba(191,232,102,0.22)', fill: true, tension: 0.3, pointRadius: 2.5, borderWidth: 2.5 }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } } },
    scales: {
      x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 8 } },
      y: { title: { display: true, text: 'Active users', color: muted, font: { size: 11, weight: '600' } }, grid: { color: 'rgba(219,215,207,0.7)' }, ticks: { precision: 0 } }
    }
  }
});

if (chartCanvas('gaSourceChart')) new Chart(chartCanvas('gaSourceChart'), {
  type: 'doughnut',
  data: { labels: data.sources.labels, datasets: [{ data: data.sources.data, backgroundColor: [brand, brandMid, lime, '#45664f', '#8aa890', '#dbd7cf'], borderWidth: 0 }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, font: { size: 11 } } } }, cutout: '58%' }
});

let gscChart;
const gscMeta = {
  position: { title: 'Daily average position', sub: 'Nov 15 – Dec 18, 2026 · final data · Lower is better', y: 'Avg. position', reverse: true, color: brandMid, key: 'position' },
  ctr: { title: 'Daily click-through rate', sub: 'Nov 15 – Dec 18, 2026 · final data', y: 'CTR (%)', reverse: false, color: brand, key: 'ctr' },
  clicks: { title: 'Daily clicks', sub: 'Nov 15 – Dec 18, 2026 · final data', y: 'Clicks', reverse: false, color: brand, key: 'clicks' },
  impressions: { title: 'Daily impressions', sub: 'Nov 15 – Dec 18, 2026 · final data', y: 'Impressions', reverse: false, color: muted, key: 'impressions' }
};

function renderGsc(mode = 'position') {
  const canvas = chartCanvas('gscChart');
  if (!canvas) return;
  const m = gscMeta[mode];
  document.getElementById('gscTitle').textContent = m.title;
  document.getElementById('gscSub').textContent = m.sub;
  if (gscChart) gscChart.destroy();
  gscChart = new Chart(canvas, {
    type: 'line',
    data: {
      labels: data.gsc.map((d) => d.week),
      datasets: [{ label: m.title, data: data.gsc.map((d) => d[m.key]), borderColor: m.color, backgroundColor: 'rgba(191,232,102,0.22)', fill: mode === 'position' || mode === 'ctr', tension: 0.35, pointRadius: 3, borderWidth: 2.5 }]
    },
    options: lineOpts(m.y, m.reverse)
  });
}
if (chartCanvas('gscChart')) {
  renderGsc('position');
  document.querySelectorAll('[data-gsc]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-gsc]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      renderGsc(btn.dataset.gsc);
    });
  });
}

if (chartCanvas('genaiChart')) new Chart(chartCanvas('genaiChart'), {
  type: 'line',
  data: {
    labels: data.genai.map((d) => d.d),
    datasets: [{ label: 'Generative AI impressions', data: data.genai.map((d) => d.i), borderColor: brand, backgroundColor: 'rgba(191,232,102,0.25)', fill: true, tension: 0.3, pointRadius: 2.5, borderWidth: 2.5 }]
  },
  options: lineOpts('Impressions')
});

if (chartCanvas('deviceChart')) new Chart(chartCanvas('deviceChart'), {
  type: 'doughnut',
  data: { labels: data.countries.labels, datasets: [{ data: data.countries.data, backgroundColor: [brand, brandMid, lime, '#45664f', '#8aa890', '#dbd7cf', '#7aa36a', '#c5d5b8'], borderWidth: 0 }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } } }, cutout: '62%' }
});

if (chartCanvas('fbViewsChart')) new Chart(chartCanvas('fbViewsChart'), {
  type: 'line',
  data: {
    labels: data.facebook.map((d) => d.d),
    datasets: [{ label: 'Post views', data: data.facebook.map((d) => d.v), borderColor: brand, backgroundColor: 'rgba(191,232,102,0.25)', fill: true, tension: 0.3, pointRadius: 2.5, borderWidth: 2.5 }]
  },
  options: lineOpts('Post views')
});

if (chartCanvas('igReachChart')) new Chart(chartCanvas('igReachChart'), {
  type: 'bar',
  data: { labels: data.instagram.labels, datasets: [{ label: 'IG post views', data: data.instagram.data, backgroundColor: brandMid, borderRadius: 2 }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { maxRotation: 45, autoSkip: true } }, y: { title: { display: true, text: 'Views', color: muted, font: { size: 11, weight: '600' } }, grid: { color: 'rgba(219,215,207,0.7)' } } } }
});
</script>
@endpush
