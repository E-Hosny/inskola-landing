<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'grade',
        'subject',
        'message',
        'source_page',
        'form_page',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'gclid',
        'fbclid',
        'ttclid',
        'referrer',
        'is_marked',
        'admin_note',
    ];

    protected $casts = [
        'is_marked' => 'boolean',
    ];

    /** Ad click-id columns and their admin labels. */
    public const CLICK_IDS = [
        'gclid' => 'Google Ads',
        'fbclid' => 'Meta Ads',
        'ttclid' => 'TikTok Ads',
    ];

    /** True when this contact has a stored visit source (saved before tracking). */
    public function hasVisitSource(): bool
    {
        foreach (array_merge(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'], array_keys(self::CLICK_IDS), ['referrer']) as $key) {
            if (filled($this->{$key})) {
                return true;
            }
        }

        return false;
    }

    /** Host of the external referrer (without www.), or null for direct / missing. */
    public function referrerHost(): ?string
    {
        $referrer = (string) $this->referrer;

        if ($referrer === '' || $referrer === 'direct') {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return $referrer;
        }

        return preg_replace('/^www\./i', '', strtolower($host));
    }

    /** Labels of the ad platforms whose click id was recorded. */
    public function adClickLabels(): array
    {
        $labels = [];
        foreach (self::CLICK_IDS as $key => $label) {
            if (filled($this->{$key})) {
                $labels[] = $label;
            }
        }

        return $labels;
    }
}
