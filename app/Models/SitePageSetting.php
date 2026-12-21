<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePageSetting extends Model
{
    protected $guarded = ['id'];

    protected static ?self $cachedInstance = null;

    protected $casts = [
        'about_features' => 'array',
        'about_stats' => 'array',
        'about_team' => 'array',
    ];

    public static function current(): self
    {
        if (self::$cachedInstance instanceof self) {
            return self::$cachedInstance;
        }

        return self::$cachedInstance = self::firstOrCreate([], [
            'about_badge' => '100% Organic & Fresh',
            'about_title' => '100% Trusted Organic Food Store',
            'about_intro' => 'We partner directly with certified local farms to bring crisp vegetables, naturally ripened fruits, and everyday organic essentials straight to your kitchen—never sitting in cold storage for weeks.',
            'about_mission_title' => 'We Delivered, You Enjoy Your Order.',
            'about_mission_body' => 'Every order is hand-inspected for freshness, packed in eco-friendly materials, and delivered on time with a 100% satisfaction guarantee.',
            'about_features' => [
                ['title' => '100% Organic Food', 'desc' => '100% healthy & fresh organic produce directly from farms.'],
                ['title' => 'Great Support 24/7', 'desc' => 'Instant access to our dedicated customer care team.'],
                ['title' => '100% Secure Payment', 'desc' => 'We ensure your checkout and data stay completely safe.'],
                ['title' => 'Fast Free Shipping', 'desc' => 'Free doorstep delivery with real-time order tracking.'],
            ],
            'about_stats' => [
                ['value' => '12+', 'label' => 'Years of Excellence'],
                ['value' => '25k+', 'label' => 'Happy Customers'],
                ['value' => '45+', 'label' => 'Partner Farms'],
                ['value' => '99%', 'label' => 'On-Time Delivery'],
            ],
            'about_team' => [
                ['name' => 'Jenny Wilson', 'role' => 'Founder & CEO', 'avatar' => '/frontend/assets/avatar-1.png'],
                ['name' => 'Jane Cooper', 'role' => 'Head of Operations', 'avatar' => '/frontend/assets/avatar-2.png'],
                ['name' => 'Cody Fisher', 'role' => 'Quality Assurance Lead', 'avatar' => '/frontend/assets/avatar-3.png'],
                ['name' => 'Robert Fox', 'role' => 'Farm Supply Director', 'avatar' => '/frontend/assets/avatar-jacob.png'],
            ],
            'contact_title' => 'Just Say Hello!',
            'contact_subtitle' => 'Have a question about an order, bulk farm supply, or partnership? Send us a message and our team will reply within 24 hours.',
            'contact_address' => 'Lincoln- 344, Illinois, Chicago, USA',
            'contact_email' => 'support@ecobazar.com',
            'contact_phone' => '(219) 555-0114',
            'contact_hours' => 'Mon - Sat: 09:00 AM - 08:00 PM',
            'contact_map_embed' => 'https://www.google.com/maps?q=Chicago,Illinois,USA&output=embed',
        ]);
    }

    public static function flushCache(): void
    {
        self::$cachedInstance = null;
    }
}
