<?php

namespace App\Support;

class ServiceReading
{
    /**
     * Articles and specialty pages that belong under a captured service page.
     *
     * @return list<array{href: string, title: string, body: string}>
     */
    public static function forSlug(string $slug): array
    {
        return match ($slug) {
            'residential-roofing--metal-roofs' => [
                ['href' => '/standing-seam-on-a-houston-home/', 'title' => 'Standing seam on a Houston home', 'body' => 'Hidden clips, a solid deck, and why screw-down metal is a different roof.'],
                ['href' => '/screws-on-a-porch-metal-roof/', 'title' => 'Screws on a porch metal roof', 'body' => 'The rubber washers on a patio roof are the leak. The house should not be built that way.'],
                ['href' => '/metal-or-asphalt-on-a-texas-house/', 'title' => 'Metal or asphalt on a Texas house', 'body' => 'Heat, hail, and the honest choice for the years you expect to stay.'],
            ],
            'residential-roofing--stone-coated-steel' => [
                ['href' => '/stone-coated-steel-instead-of-tile/', 'title' => 'Stone-coated steel instead of tile', 'body' => 'Same profile from the curb, a fraction of the weight on the rafters.'],
                ['href' => '/residential-roofing/tile-roofs/', 'title' => 'Tile roof repair', 'body' => 'When the tile can stay, and when the underlayment means it cannot.'],
                ['href' => '/tile-roofs-in-houston-suburbs/', 'title' => 'Tile roofs in Houston suburbs', 'body' => 'Katy, Cypress, and the leak that starts under a tile that still looks fine.'],
            ],
            'residential-roofing--roof-repair' => [
                ['href' => '/golf-ball-hail-from-katy-to-tomball/', 'title' => 'Golf ball hail from Katy to Tomball', 'body' => 'The December 13 sizes, and what Cypress and Conroe were actually warned for.'],
                ['href' => '/roof-repair-in-cypress/', 'title' => 'Roof repair in Cypress', 'body' => 'A boot, a flashing, or a valley. Tile on those streets does not get walked.'],
                ['href' => '/do-roofers-replace-fascia/', 'title' => 'Do roofers replace fascia', 'body' => 'Yes, when the eave board is soft and the starter course depends on it.'],
                ['href' => '/what-roof-repair-near-me-should-mean/', 'title' => 'What roof repair near me should mean', 'body' => 'A local crew that finds the leak, not a form that sells the address.'],
                ['href' => '/when-a-roof-leak-is-an-emergency/', 'title' => 'When a roof leak is an emergency', 'body' => 'Water still coming in tonight is a tarp. A dry stain can wait.'],
                ['href' => '/kickout-flashing-at-the-sidewall/', 'title' => 'Kickout flashing at the sidewall', 'body' => 'The small metal turn that keeps rain out from behind the siding.'],
                ['href' => '/residential-roofing/tile-roofs/', 'title' => 'Tile roof repair', 'body' => 'Broken tiles and failed underlayment on Houston suburb houses.'],
                ['href' => '/skylight-leak-that-is-the-flashing/', 'title' => 'When the skylight leak is the flashing', 'body' => 'New glass in the same hole does not fix a bad curb.'],
            ],
            'residential-roofing--roof-installation' => [
                ['href' => '/replacing-a-roof-in-spring/', 'title' => 'Replacing a roof in Spring', 'body' => 'Tear-off and a look at the deck on the north side of Houston.'],
                ['href' => '/what-a-tomball-roof-estimate-includes/', 'title' => 'What a Tomball roof estimate includes', 'body' => 'Tear-off, deck, flashing, permit, and dry-in. A street photo leaves those out.'],
                ['href' => '/replacing-a-roof-in-tomball/', 'title' => 'Replacing a roof in Tomball', 'body' => 'Tear-off, a look at the deck, and a dry-in before the new shingles.'],
                ['href' => '/what-changes-the-price-of-a-houston-roof/', 'title' => 'What changes the price of a Houston roof', 'body' => 'Pitch, layers, deck, and access move the number. A street photo does not.'],
                ['href' => '/when-to-replace-a-roof-in-houston/', 'title' => 'When to replace a roof in Houston', 'body' => 'Pick a dry stretch. Do not open the roof the week a storm is named.'],
            ],
            'commercial-roofing--coatings-restoration' => [
                ['href' => '/when-a-commercial-roof-gets-a-coating/', 'title' => 'When a commercial roof gets a coating', 'body' => 'A dry, attached roof can take a coating. Wet insulation cannot.'],
                ['href' => '/ponding-water-on-a-low-slope-roof/', 'title' => 'Ponding water on a low-slope roof', 'body' => 'Water still there two days later, even when the drains are open.'],
                ['href' => '/tpo-seams-in-texas-heat/', 'title' => 'TPO seams in Texas heat', 'body' => 'The weld opens while the white field still looks new.'],
            ],
            'residential-roofing' => [
                ['href' => '/residential-roofing/tile-roofs/', 'title' => 'Tile roofs', 'body' => 'Repair and replacement for concrete and clay tile in the Houston suburbs.'],
                ['href' => '/residential-roofing/slate-roofs/', 'title' => 'Slate roofs', 'body' => 'Hook repairs and copper details on older Houston houses.'],
                ['href' => '/residential-roofing/metal-roofs/', 'title' => 'Metal roofs', 'body' => 'Standing seam for the house. Screw-down stays on the porch.'],
            ],
            'commercial-roofing--repair-preventative-maintenance' => [
                ['href' => '/ponding-water-on-a-low-slope-roof/', 'title' => 'Ponding water on a low-slope roof', 'body' => 'Water still there two days later, even when the drains are open.'],
                ['href' => '/tpo-seams-in-texas-heat/', 'title' => 'TPO seams in Texas heat', 'body' => 'The weld opens while the white field still looks new.'],
                ['href' => '/parapet-coping-that-leaks/', 'title' => 'Parapet coping that leaks', 'body' => 'The stain along the outside wall starts at the cap, not in the middle of the roof.'],
            ],
            'commercial-roofing--inspections-condition-reports' => [
                ['href' => '/what-a-commercial-roof-inspection-includes/', 'title' => 'What a commercial roof inspection includes', 'body' => 'Seams, drains, curbs, and a core when the question is wet insulation.'],
                ['href' => '/ponding-water-on-a-low-slope-roof/', 'title' => 'Ponding water on a low-slope roof', 'body' => 'Water still there two days later, even when the drains are open.'],
                ['href' => '/tpo-seams-in-texas-heat/', 'title' => 'TPO seams in Texas heat', 'body' => 'The weld opens while the white field still looks new.'],
            ],
            'commercial-roofing--roof-replacement-installation' => [
                ['href' => '/pvc-or-tpo-on-a-houston-flat-roof/', 'title' => 'PVC or TPO on a Houston flat roof', 'body' => 'Both can look white from the lot. Grease and the size of the building decide.'],
                ['href' => '/a-roof-wedge-for-ponding-in-houston/', 'title' => 'A roof wedge for ponding in Houston', 'body' => 'Tapered insulation moves the water. A new sheet over the same low spot does not.'],
                ['href' => '/tpo-seams-in-texas-heat/', 'title' => 'TPO seams in Texas heat', 'body' => 'When a weld repair is enough, and when the sheet is finished.'],
                ['href' => '/ponding-water-on-a-low-slope-roof/', 'title' => 'Ponding on a low-slope roof', 'body' => 'A new membrane over the same low spot reproduces the pond.'],
                ['href' => '/commercial-roofing-in-humble-tx/', 'title' => 'Commercial roofing in Humble', 'body' => 'The commercial repair search we already show up for on the east side.'],
            ],
            default => [],
        };
    }
}
