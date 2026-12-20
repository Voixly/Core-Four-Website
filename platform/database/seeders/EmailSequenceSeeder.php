<?php

namespace Database\Seeders;

use App\Models\EmailSend;
use App\Models\EmailSequence;
use App\Models\Setting;
use App\Support\ResidentialEmailSchema;
use Illuminate\Database\Seeder;

class EmailSequenceSeeder extends Seeder
{
    protected bool $replaceProspectSteps = false;

    public function run(): void
    {
        ResidentialEmailSchema::ensure();
        $this->seedResidential();
        $this->refreshResidentialCopyOnce();
        $this->refreshResidentialFirstEmailOnce();
        $this->refreshResidentialProspectCopyOnce();
        $this->seedCommercial();
        $this->seedResidentialProspects();
        $this->seedCommercialProspects();
        $this->seedCoatingsProspects();
        $this->seedReviewShield();
        $this->refreshProspectCopyOnce();
    }

    public function ensureReviewShield(): void
    {
        $this->seedReviewShield();
    }

    protected function seedResidential(): void
    {
        $sequence = $this->residentialSequence();

        $this->writeSteps($sequence, [
            [0, 'How did your roof hold up in the recent storms?', "A shingle in your yard is hard to miss. A loose one still on your roof is a lot harder to spot from the driveway.\n\nIf the recent storms came through your neighborhood, let us take a look before the next rain.\n\nWe’ll inspect your roof for free, show you the photos, and explain what needs attention. If everything looks good, we’ll tell you that, too."],
            [7, 'Before you paint over that ceiling stain', "A brown spot shows up on your ceiling after a heavy rain. A few days later, it’s dry. Can you paint over it?\n\nFirst, find out how the water got in. A cracked seal around one vent can let rain in even when the rest of your roof is fine.\n\nIf a small repair will take care of it, that’s what we’ll recommend."],
            [14, 'Want me to send you a few inspection times?', "Would morning or afternoon work better for your free roof inspection?\n\nIf we can check everything from outside, you won’t need to be home. We’ll send you the photos that same day.\n\nJust reply “morning” or “afternoon” and I’ll send you a couple of openings."],
        ]);
    }

    protected function residentialSequence(): EmailSequence
    {
        $sequence = EmailSequence::query()->where('name', 'Residential inspection emails')->first()
            ?: EmailSequence::query()->where('name', 'Residential 12-month nurture')->first();

        if (! $sequence) {
            return EmailSequence::query()->create([
                'name' => 'Residential inspection emails',
                'audience' => 'residential',
                'is_active' => true,
                'description' => 'Three notes after a residential guide download, on day 1, day 8, and day 15. They stop when the homeowner asks for an inspection, replies, books, or unsubscribes.',
            ]);
        }

        return $sequence;
    }

    protected function refreshResidentialCopyOnce(): void
    {
        try {
            if (Setting::get('residential_inspection_email_v1') === '1') {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $sequence = $this->residentialSequence();
        $sequence->update([
            'name' => 'Residential inspection emails',
            'audience' => 'residential',
            'is_active' => true,
            'description' => 'Three notes after a residential guide download, on day 1, day 8, and day 15. They stop when the homeowner asks for an inspection, replies, books, or unsubscribes.',
        ]);

        $steps = [
            [0, 'How did your roof hold up in the recent storms?', 'Get a free check for wind and hail damage, with photos of your roof.', "A shingle in your yard is hard to miss. A loose one still on your roof is a lot harder to spot from the driveway.\n\nIf the recent storms came through your neighborhood, let us take a look before the next rain.\n\nWe’ll inspect your roof for free, show you the photos, and explain what needs attention. If everything looks good, we’ll tell you that, too."],
            [7, 'Before you paint over that ceiling stain', 'A dry spot doesn’t always mean the leak is gone.', "A brown spot shows up on your ceiling after a heavy rain. A few days later, it’s dry. Can you paint over it?\n\nFirst, find out how the water got in. A cracked seal around one vent can let rain in even when the rest of your roof is fine.\n\nIf a small repair will take care of it, that’s what we’ll recommend."],
            [14, 'Want me to send you a few inspection times?', 'You may not even need to be home.', "Would morning or afternoon work better for your free roof inspection?\n\nIf we can check everything from outside, you won’t need to be home. We’ll send you the photos that same day.\n\nJust reply “morning” or “afternoon” and I’ll send you a couple of openings."],
        ];

        foreach ($steps as $index => [$delay, $subject, $preview, $body]) {
            $sequence->steps()->updateOrCreate(
                ['position' => $index + 1],
                [
                    'delay_days' => $delay,
                    'subject' => $subject,
                    'preview' => $preview,
                    'body' => $body,
                    'is_active' => true,
                ]
            );
        }

        $retired = $sequence->steps()->where('position', '>', 3)->pluck('id');
        if ($retired->isNotEmpty()) {
            $sequence->steps()->whereIn('id', $retired)->update(['is_active' => false]);
        }

        $stepIds = $sequence->steps()->pluck('id');
        if ($stepIds->isNotEmpty()) {
            EmailSend::query()
                ->whereIn('email_step_id', $stepIds)
                ->where('status', 'scheduled')
                ->update(['status' => 'skipped', 'error' => 'Residential campaign was replaced.']);
        }

        try {
            Setting::put('residential_inspection_email_v1', '1');
        } catch (\Throwable) {
            // The new notes are still saved for this boot.
        }
    }

    protected function refreshResidentialFirstEmailOnce(): void
    {
        try {
            if (Setting::get('residential_inspection_email_v2') === '1') {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $sequence = $this->residentialSequence();
        $sequence->steps()->updateOrCreate(
            ['position' => 1],
            [
                'delay_days' => 0,
                'subject' => 'How did your roof hold up in the recent storms?',
                'preview' => 'Get a free check for wind and hail damage, with photos of your roof.',
                'body' => "A shingle in your yard is hard to miss. A loose one still on your roof is a lot harder to spot from the driveway.\n\nIf the recent storms came through your neighborhood, let us take a look before the next rain.\n\nWe’ll inspect your roof for free, show you the photos, and explain what needs attention. If everything looks good, we’ll tell you that, too.",
                'is_active' => true,
            ]
        );

        try {
            Setting::put('residential_inspection_email_v2', '1');
        } catch (\Throwable) {
            // The storm note is still saved for this boot.
        }
    }

    protected function seedCommercial(): void
    {
        $sequence = EmailSequence::query()->firstOrCreate(
            ['name' => 'Commercial 12-month nurture'],
            [
                'audience' => 'commercial',
                'is_active' => true,
                'description' => 'Shorter ROI / survey sequence for property managers and owners.',
            ]
        );

        $steps = [
            [0, 'Your scorecard and the survey next step', "Hello {{first_name}},\n\nThanks for the commercial guide. Next step is a roof survey: condition, remaining life, and a bid you can take to ownership. Night and weekend work is available so tenants stay put.\n\nRequest the survey or call (281) 541-0027.\n\n— Core Four Roofing"],
            [7, 'Downtime is the expensive part', "{{first_name}}, a slow leak over a tenant suite costs more than membrane. We plan tear-off windows around your operations.\n\nIf you have an active leak in {{city}}, call (281) 541-0027.\n\n— Core Four"],
            [30, 'Capital planning vs emergency spend', "Hello {{first_name}},\n\nMost Houston buildings we survey are 2–4 years from replacement and still being patched. A scored survey lets you budget the right year — not the storm year.\n\n— Core Four Roofing"],
            [60, 'How the bid and schedule work', "{{first_name}}, survey → written scope → material options (TPO, EPDM, mod-bit, BUR) → night/weekend install if needed. One superintendent, one number.\n\n— Core Four"],
            [90, 'Proof, not slogans', "Hello {{first_name}},\n\n1000+ jobs, BBB A+, lifetime workmanship. We can share recent commercial photos from the Houston metro — we will not invent a case study.\n\n— Core Four Roofing"],
            [120, 'Heat load on white TPO', "{{first_name}}, Houston heat is a line item. Reflective TPO often pays back on HVAC before the membrane is mid-life. Worth a look on the next survey.\n\n— Core Four"],
            [180, 'Patch program or replace?', "Hello {{first_name}},\n\nIf the core is wet, patches are a delay tactic. If it is isolated, a maintenance program is cheaper. We will say which one you have.\n\n— Core Four Roofing"],
            [240, 'Capex that ownership will approve', "{{first_name}}, we write scopes that a lender or out-of-state owner can understand: remaining life, leak risk, and a number. Ask for that packet.\n\n— Core Four"],
            [270, 'Drainage and edge metal', "Hello {{first_name}},\n\nFailed edge metal and ponding end more Houston commercial roofs than the field membrane. We check both on every survey.\n\n— Core Four Roofing"],
            [300, 'Survey CTA', "{{first_name}}, if the building in {{city}} is still on the maybe list, request the commercial roof survey. (281) 541-0027.\n\n— Core Four"],
            [330, 'Warranty and who answers the phone', "Hello {{first_name}},\n\nIntegrity: you get a living contact at Tomball HQ, not a vanishing sub. Lifetime workmanship on our install.\n\n— Core Four Roofing"],
            [365, 'Annual commercial inspection', "{{first_name}}, annual inspection offer for the {{city}} asset. Photos, score, and a one-page recommendation. Call (281) 541-0027.\n\n— Core Four Roofing"],
        ];

        $this->writeSteps($sequence, $steps);
    }

    protected function seedResidentialProspects(): void
    {
        $sequence = EmailSequence::query()->firstOrCreate(
            ['name' => 'Residential prospect outreach'],
            [
                'audience' => 'residential',
                'is_active' => true,
                'description' => 'Sales outreach for homeowners. Free inspection, hail, insurance, timing, and financing.',
            ]
        );

        $this->writeSteps($sequence, $this->residentialCampaignSteps());
    }

    /**
     * @return list<array{0: int, 1: string, 2: string}>
     */
    protected function residentialCampaignSteps(): array
    {
        return [
            [0, 'How did your roof hold up in the recent storms?', "A shingle in your yard is hard to miss. A loose one still on your roof is a lot harder to spot from the driveway.\n\nIf the recent storms came through your neighborhood, let us take a look before the next rain.\n\nWe’ll inspect your roof for free, show you the photos, and explain what needs attention. If everything looks good, we’ll tell you that, too."],
            [7, 'Before you paint over that ceiling stain', "A brown spot shows up on your ceiling after a heavy rain. A few days later, it’s dry. Can you paint over it?\n\nFirst, find out how the water got in. A cracked seal around one vent can let rain in even when the rest of your roof is fine.\n\nIf a small repair will take care of it, that’s what we’ll recommend."],
            [14, 'Want me to send you a few inspection times?', "Would morning or afternoon work better for your free roof inspection?\n\nIf we can check everything from outside, you won’t need to be home. We’ll send you the photos that same day.\n\nJust reply “morning” or “afternoon” and I’ll send you a couple of openings."],
        ];
    }

    protected function refreshResidentialProspectCopyOnce(): void
    {
        try {
            if (Setting::get('residential_prospect_email_v1') === '1') {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $sequence = EmailSequence::query()->where('name', 'Residential prospect outreach')->first();
        if (! $sequence) {
            return;
        }

        $sequence->update([
            'description' => 'Three notes for a residential prospect, on day 1, day 8, and day 15. They stop when the homeowner asks for an inspection, replies, books, or unsubscribes.',
        ]);

        $previews = [
            1 => 'Get a free check for wind and hail damage, with photos of your roof.',
            2 => 'A dry spot doesn’t always mean the leak is gone.',
            3 => 'You may not even need to be home.',
        ];

        foreach ($this->residentialCampaignSteps() as $index => [$delay, $subject, $body]) {
            $sequence->steps()->updateOrCreate(
                ['position' => $index + 1],
                [
                    'delay_days' => $delay,
                    'subject' => $subject,
                    'preview' => $previews[$index + 1],
                    'body' => $body,
                    'is_active' => true,
                ]
            );
        }

        $retired = $sequence->steps()->where('position', '>', 3)->pluck('id');
        if ($retired->isNotEmpty()) {
            $sequence->steps()->whereIn('id', $retired)->update(['is_active' => false]);
            EmailSend::query()
                ->whereIn('email_step_id', $retired)
                ->where('status', 'scheduled')
                ->update(['status' => 'skipped', 'error' => 'Residential outreach was replaced.']);
        }

        try {
            Setting::put('residential_prospect_email_v1', '1');
        } catch (\Throwable) {
            // The outreach notes are still saved for this boot.
        }
    }

    protected function seedCommercialProspects(): void
    {
        $sequence = EmailSequence::query()->firstOrCreate(
            ['name' => 'Commercial prospect outreach'],
            [
                'audience' => 'commercial',
                'is_active' => true,
                'description' => 'Sales outreach for owners and managers. Free survey, leaks, a bid ownership can use, and after-hours work.',
            ]
        );

        $steps = [
            [0, 'Free roof survey for your {{city}} building', "Hello {{first_name}},\n\nIf you own or manage a building in {{city}}, Core Four will survey the roof at no charge. You get photos, years left, and a price ownership can approve. We cover Greater Houston, and we can work nights and weekends so tenants stay put.\n\nCall (281) 541-0027 and ask for a commercial survey.\n\n— Core Four Roofing"],
            [3, 'A tenant leak costs more than the roof', "{{first_name}}, one leak over an occupied suite costs more in lost rent and complaints than the repair. We find where the water gets in, document it, and schedule the fix around your hours.\n\nIf {{city}} is leaking now, call (281) 541-0027. We answer 24/7.\n\n— Core Four Roofing"],
            [10, 'A survey an owner can forward', "Hello {{first_name}},\n\nYou get photos of the field, edges, and drains, a remaining-life note, and a written number. TPO, metal, modified bitumen, or a repair. We name the one the building needs, so an out-of-town owner can read it without a translation.\n\nCall (281) 541-0027 to put {{city}} on the survey list.\n\n— Core Four Roofing"],
            [21, 'The same patch every storm is the tell', "{{first_name}}, a roof that gets patched after every cell is already in its replacement window. The survey tells you whether you have two years or two months, so the capital request happens on your calendar instead of during the next named storm.\n\nCall (281) 541-0027.\n\n— Core Four Roofing"],
            [35, 'We can work while the building stays open', "Hello {{first_name}},\n\nTear-off and recover can be set for night or weekend. One superintendent stays on the job. You get one phone number.\n\nIf you want that for {{city}}, call (281) 541-0027. We start with the free survey.\n\n— Core Four Roofing"],
            [45, 'Can we survey the building this month?', "{{first_name}}, the offer is a free roof survey, photos, and a bid. If the roof is fine, we will say so.\n\nCall (281) 541-0027 and we will get {{city}} on the board.\n\n— Core Four Roofing"],
        ];

        if ($this->replaceProspectSteps) {
            $sequence->update(['description' => 'Sales outreach for owners and managers. Free survey, leaks, a bid ownership can use, and after-hours work.']);
        }
        $this->writeSteps($sequence, $steps, $this->replaceProspectSteps);
    }

    protected function seedCoatingsProspects(): void
    {
        $sequence = EmailSequence::query()->firstOrCreate(
            ['name' => 'Commercial coatings prospect outreach'],
            [
                'audience' => 'commercial',
                'is_active' => true,
                'description' => 'Sales outreach for commercial coatings. Quote a restoration instead of a tear-off when the roof qualifies.',
            ]
        );

        $steps = [
            [0, 'Skip the tear-off on the {{city}} roof', "Hello {{first_name}},\n\nIf the commercial roof in {{city}} is aging and the deck is still sound, a silicone or acrylic coating can add 10 to 20 years without hauling the old roof off. Core Four does that restoration across Greater Houston.\n\nThe look is free. We confirm the roof qualifies, then we quote it. Call (281) 541-0027.\n\n— Core Four Roofing"],
            [3, 'Often half the cost of a new commercial roof', "{{first_name}}, a coating skips the tear-off, the dumpsters, and most of the labor. On a roof that qualifies, the job typically runs 50 to 70 percent less than a full replacement, and the building stays open while we apply it.\n\nCall (281) 541-0027 and ask for a coating quote in {{city}}.\n\n— Core Four Roofing"],
            [10, 'Silicone where it ponds, acrylic where it drains', "Hello {{first_name}},\n\nAcrylic is the reflective coat when water leaves the roof. Silicone stays waterproof where water sits, which is the flat-roof problem here. Either one cures into one seamless membrane, so the old seams stop being the leak path.\n\nWe will tell you which one the {{city}} roof needs. Call (281) 541-0027.\n\n— Core Four Roofing"],
            [21, 'A white roof in Houston heat', "{{first_name}}, a bright coating throws sun off the building instead of into the air conditioning. Tenants and customers stay inside. There is no tear-off crew shaking the ceiling.\n\nWant a price for {{city}}? Call (281) 541-0027.\n\n— Core Four Roofing"],
            [35, 'A 10 to 20 year warranty, when it qualifies', "Hello {{first_name}},\n\nThese systems carry manufacturer warranties of 10 to 20 years when the roof is a real candidate. If the insulation is too wet for a coating, we will say replacement. We will not sell a system that fails.\n\nCall (281) 541-0027. Financing is available if the owner wants it in this budget year.\n\n— Core Four Roofing"],
            [45, 'Want the coating number for {{city}}?', "{{first_name}}, we can get on that roof and send a quote. If a coating is the wrong tool, you hear that before anyone talks contract.\n\nCall (281) 541-0027 and ask for commercial coatings.\n\n— Core Four Roofing"],
        ];

        if ($this->replaceProspectSteps) {
            $sequence->update(['description' => 'Sales outreach for commercial coatings. Quote a restoration instead of a tear-off when the roof qualifies.']);
        }
        $this->writeSteps($sequence, $steps, $this->replaceProspectSteps);
    }

    protected function seedReviewShield(): void
    {
        $replace = false;
        try {
            $replace = Setting::get('review_email_copy_v2') !== '1';
        } catch (\Throwable) {
            $replace = false;
        }

        $sequence = EmailSequence::query()->firstOrCreate(
            ['name' => 'Review Shield'],
            [
                'audience' => 'residential',
                'is_active' => true,
                'description' => 'Four short notes after a finished job. The first goes when you check Email them the link. The rest follow on day 3, day 7, and day 14, and they stop if the customer already rated.',
            ]
        );

        if ($replace) {
            $sequence->update([
                'description' => 'Four short notes after a finished job. The first goes when you check Email them the link. The rest follow on day 3, day 7, and day 14, and they stop if the customer already rated.',
            ]);
        }

        $this->writeSteps($sequence, [
            [0, 'How did the roof turn out, {{first_name}}?', "Hi {{first_name}},\n\nThank you for letting us work on {{job}}. We hope the place looks the way you wanted when we pulled out of the driveway.\n\nIf you have a minute, tell us how it actually went. It stays with us first. It is not a public review unless you decide it should be.\n\n— Bryan\nCore Four Roofing\n(281) 541-0027"],
            [3, 'Still thinking about {{job}}', "Hi {{first_name}},\n\nJust me again. A lot of people mean to answer and then the week gets away from them.\n\nIf the work at {{job}} in {{city}} went well, or if something is still bothering you, I want to hear it. The link takes about a minute.\n\n— Bryan"],
            [7, 'The next homeowner in {{city}} will ask', "Hi {{first_name}},\n\nPeople trust a neighbor more than an ad. If we earned it on {{job}}, a short honest rating helps the next person in {{city}} pick a crew. If we missed something, say that too. I would rather hear it from you.\n\n— Bryan\nCore Four Roofing"],
            [14, 'Last note from me, {{first_name}}', "Hi {{first_name}},\n\nThis is the last email I will send about a rating. I will not keep popping up.\n\nIf {{job}} is sitting right, the link is still there. If it is not, call me at (281) 541-0027 and we will make it right. Either way, thank you for the work.\n\n— Bryan"],
        ], $replace);

        if ($replace) {
            try {
                Setting::put('review_email_copy_v2', '1');
            } catch (\Throwable) {
                // The new notes are still saved for this boot.
            }
        }
    }

    protected function refreshProspectCopyOnce(): void
    {
        try {
            if (Setting::get('prospect_email_copy_v4')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $this->replaceProspectSteps = true;
        $this->seedResidentialProspects();
        $this->seedCommercialProspects();
        $this->seedCoatingsProspects();
        $this->replaceProspectSteps = false;

        try {
            Setting::put('prospect_email_copy_v4', '1');
        } catch (\Throwable) {
            // The copy is still updated for this boot.
        }
    }

    protected function writeSteps(EmailSequence $sequence, array $steps, bool $replace = false): void
    {
        foreach ($steps as $index => [$delay, $subject, $body]) {
            $values = [
                'delay_days' => $delay,
                'subject' => $subject,
                'body' => $body,
                'is_active' => true,
            ];
            if ($replace) {
                $sequence->steps()->updateOrCreate(['position' => $index + 1], $values);
            } else {
                $sequence->steps()->firstOrCreate(['position' => $index + 1], $values);
            }
        }
    }
}
