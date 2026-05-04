<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    protected $fillable = [
        'hero_video',
        'hero_ticket_url',
        'hero_title1',
        'hero_subtitle',
        'hero_title2',
        'quote3_image',
        'quote3_text',
        'quote3_author',
        'about_title',
        'about_content',
        'partner_heading',
        'partner_description',
        'partner_btn_text',
        'partner_btn_url',
        'contact_au_name',
        'contact_au_company',
        'contact_au_email',
        'contact_intl_name',
        'contact_intl_company',
        'contact_intl_email',
        'contact_logo',
    ];

    /**
     * Get (or create) the single settings row.
     */
    public static function instance(): static
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
