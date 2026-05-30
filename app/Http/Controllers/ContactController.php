<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;

class ContactController extends Controller
{
    public function index()
    {
        $settings = [
            'contact_address'       => SiteSetting::get('contact_address', 'г. Ижевск, ул. Пушкинская, д. 10'),
            'contact_phone'         => SiteSetting::get('contact_phone', '+7 (800) 555-35-35'),
            'contact_phone_raw'     => SiteSetting::get('contact_phone_raw', '+78005553535'),
            'contact_email'         => SiteSetting::get('contact_email', 'info@lapkin.ru'),
            'contact_working_hours' => SiteSetting::get('contact_working_hours', 'Пн-Вс: 9:00 — 21:00'),
            'social_vk'             => SiteSetting::get('social_vk', ''),
            'social_tg'             => SiteSetting::get('social_tg', ''),
            'social_instagram'      => SiteSetting::get('social_instagram', ''),
        ];

        return view('contacts', compact('settings'));
    }
}