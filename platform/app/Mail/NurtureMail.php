<?php

namespace App\Mail;

use App\Models\EmailSend;
use App\Models\EmailStep;
use App\Models\Lead;
use App\Support\EmailClickTracker;
use App\Support\SiteSeo;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class NurtureMail extends Mailable
{
    use Queueable, SerializesModels;

    public const RESIDENTIAL_SEQUENCE = 'Residential inspection emails';

    public const RESIDENTIAL_OUTREACH = 'Residential prospect outreach';

    public function __construct(public EmailStep $step, public Lead $lead, public ?EmailSend $send = null)
    {
    }

    public function envelope(): Envelope
    {
        $replyTo = [new Address((string) config('mail.from.address'), (string) config('mail.from.name'))];
        $inbound = $this->lead->replyAddress();
        if ($inbound && strtolower($inbound) !== strtolower((string) config('mail.from.address'))) {
            array_unshift($replyTo, new Address($inbound, 'Core Four Roofing'));
        }

        return new Envelope(
            subject: $this->personalize($this->step->subject),
            replyTo: $replyTo,
        );
    }

    public function headers(): Headers
    {
        $unsubscribe = $this->unsubscribeUrl();
        if (! $this->isResidentialCampaign() || $unsubscribe === '') {
            return new Headers;
        }

        return new Headers(text: [
            'List-Unsubscribe' => '<'.$unsubscribe.'>',
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ]);
    }

    public function content(): Content
    {
        $this->step->loadMissing('sequence');

        if ($this->isResidentialCampaign()) {
            [$ctaLabel, $ctaUrl] = $this->residentialCta();

            return new Content(
                html: 'emails.residential-inspection',
                text: 'emails.residential-inspection-text',
                with: [
                    'title' => $this->personalize($this->step->subject),
                    'preheader' => $this->residentialPreheader(),
                    'firstName' => $this->firstName(),
                    'repName' => $this->repName(),
                    'bodyHtml' => $this->residentialBodyHtml(),
                    'bodyText' => trim($this->personalize($this->step->body)),
                    'ctaLabel' => $ctaLabel,
                    'ctaUrl' => EmailClickTracker::forSend($this->send, $ctaUrl),
                    'hideCta' => $ctaUrl === null,
                    'unsubscribeUrl' => $this->unsubscribeUrl() ?: SiteSeo::url('/privacy-policy/'),
                ],
            );
        }

        [$ctaLabel, $ctaUrl] = $this->cta();

        return new Content(
            view: 'emails.nurture',
            with: [
                'lead' => $this->lead,
                'title' => $this->personalize($this->step->subject),
                'preheader' => $this->preheader(),
                'bodyHtml' => $this->bodyHtml(),
                'ctaLabel' => $ctaLabel,
                'ctaUrl' => EmailClickTracker::forSend($this->send, $ctaUrl),
            ],
        );
    }

    protected function isResidentialCampaign(): bool
    {
        return in_array($this->step->sequence?->name ?? '', [self::RESIDENTIAL_SEQUENCE, self::RESIDENTIAL_OUTREACH], true);
    }

    protected function cta(): array
    {
        $name = (string) ($this->step->sequence?->name ?? '');
        $contact = SiteSeo::url('/contact-core-four-roofing/');

        if (str_contains($name, 'coatings')) {
            return ['Get a coating quote', $contact];
        }

        if (str_contains($name, 'Commercial')) {
            return ['Request a roof survey', $contact];
        }

        return ['Get a free inspection', $contact];
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    protected function residentialCta(): array
    {
        if ((int) $this->step->position >= 3) {
            return [null, null];
        }

        $week = (int) $this->step->position === 2 ? 'week_2' : 'week_1';
        $url = SiteSeo::url('/contact-core-four-roofing/').'?'.http_build_query([
            'utm_source' => 'core_four',
            'utm_medium' => 'email',
            'utm_campaign' => 'residential_inspection',
            'utm_content' => $week,
        ]);

        return ['Request my free roof inspection', $url];
    }

    protected function personalize(string $text): string
    {
        return strtr($text, [
            '{{first_name}}' => $this->firstName(),
            '{{name}}' => $this->lead->name,
            '{{city}}' => $this->lead->city ?: 'your area',
            '{{rep_name}}' => $this->repName(),
        ]);
    }

    protected function firstName(): string
    {
        $first = trim(explode(' ', trim((string) $this->lead->name))[0] ?? '');

        return $first !== '' ? $first : 'there';
    }

    protected function repName(): string
    {
        $this->lead->loadMissing('assignee');
        $assigned = trim((string) ($this->lead->assignee?->name ?? ''));
        if ($assigned !== '') {
            return explode(' ', $assigned)[0];
        }

        return 'Bryan';
    }

    protected function residentialPreheader(): string
    {
        $preview = trim((string) $this->step->preview);
        if ($preview !== '') {
            return $this->personalize($preview);
        }

        return $this->preheader();
    }

    protected function residentialBodyHtml(): string
    {
        $blocks = preg_split('/\n\s*\n/', trim($this->personalize($this->step->body))) ?: [];

        return collect($blocks)
            ->map(fn (string $block) => '<p style="margin:0 0 17px;color:#45664f">'.nl2br(e($block)).'</p>')
            ->implode('');
    }

    protected function unsubscribeUrl(): string
    {
        if (! $this->lead->exists || ! $this->lead->id) {
            return '';
        }

        return URL::signedRoute('email.unsubscribe', ['lead' => $this->lead->id]);
    }

    protected function preheader(): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $this->personalize($this->step->body)) ?? '');
        $text = preg_replace('/^(Hi|Hello)\s+[^,]+,\s*/i', '', $text) ?? $text;

        return mb_substr(trim($text), 0, 110);
    }

    protected function bodyHtml(): string
    {
        $blocks = preg_split('/\n\s*\n/', trim($this->personalize($this->step->body))) ?: [];

        return collect($blocks)
            ->map(function (string $block) {
                $html = nl2br(e($block));
                $html = preg_replace(
                    '#(https://[^\s<]+)#',
                    '<a href="$1" style="color:#0f2418">$1</a>',
                    $html
                ) ?? $html;
                $html = str_replace(
                    '(281) 541-0027',
                    '<a href="tel:2815410027" style="color:#0f2418">(281) 541-0027</a>',
                    $html
                );

                return '<p style="margin:0 0 16px">'.$html.'</p>';
            })
            ->implode('');
    }
}
