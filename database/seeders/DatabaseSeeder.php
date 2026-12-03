<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'New Activation Scheme',
                'slug' => 'new-activation-40',
                'category' => 'activation',
                'price' => 999,
                'billing_cycle' => 'one-time',
                'speed_mbps' => 40,
                'speed_label' => '40 Mbps',
                'validity' => 'Validity: 90 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 1,
            ],
            [
                'name' => 'New Activation Scheme',
                'slug' => 'new-activation-100',
                'category' => 'activation',
                'price' => 1599,
                'billing_cycle' => 'one-time',
                'speed_mbps' => 100,
                'speed_label' => '100 Mbps',
                'validity' => 'Validity: 90 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 2,
            ],
            [
                'name' => 'Hurricane',
                'slug' => 'hurricane-monthly',
                'category' => 'monthly',
                'price' => 999,
                'billing_cycle' => '/ month',
                'speed_mbps' => 100,
                'speed_label' => '100 Mbps',
                'validity' => 'Validity: 30 days',
                'is_popular' => true,
                'badge_text' => 'MOST POPULAR',
                'sort_order' => 3,
            ],
            [
                'name' => 'Swift',
                'slug' => 'swift-15',
                'category' => 'monthly',
                'price' => 490,
                'billing_cycle' => '/ month',
                'speed_mbps' => 15,
                'speed_label' => '15 Mbps',
                'validity' => 'Validity: 30 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Speed',
                'slug' => 'speed-40',
                'category' => 'monthly',
                'price' => 555,
                'billing_cycle' => '/ month',
                'speed_mbps' => 40,
                'speed_label' => '40 Mbps',
                'validity' => 'Validity: 90 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 5,
            ],
            [
                'name' => 'Velocity',
                'slug' => 'velocity-70',
                'category' => 'monthly',
                'price' => 885,
                'billing_cycle' => '/ month',
                'speed_mbps' => 70,
                'speed_label' => '70 Mbps',
                'validity' => 'Validity: 30 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 6,
            ],
            [
                'name' => 'Swift',
                'slug' => 'swift-20-cap',
                'category' => 'monthly',
                'price' => 490,
                'billing_cycle' => '/ month',
                'speed_mbps' => 20,
                'speed_label' => '20 Mbps · Unlimited (150 GB cap)',
                'validity' => 'Validity: 30 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 7,
            ],
            [
                'name' => 'Corporate',
                'slug' => 'corporate-40',
                'category' => 'monthly',
                'price' => 1238,
                'billing_cycle' => '/ month',
                'speed_mbps' => 40,
                'speed_label' => '40 Mbps',
                'validity' => 'Validity: 150 days',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 8,
            ],
            [
                'name' => 'Velocity · 6M',
                'slug' => 'velocity-6m',
                'category' => 'semi_annual',
                'price' => 5310,
                'billing_cycle' => '6+1 months',
                'speed_mbps' => 70,
                'speed_label' => '70 Mbps · Unlimited',
                'validity' => 'Validity: 6 + 1 months',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 9,
            ],
            [
                'name' => 'Hurricane · 6M',
                'slug' => 'hurricane-6m',
                'category' => 'semi_annual',
                'price' => 5997,
                'billing_cycle' => '6+1 months',
                'speed_mbps' => 100,
                'speed_label' => '100 Mbps · Unlimited',
                'validity' => 'Validity: 6 + 1 months',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 10,
            ],
            [
                'name' => 'Speed · 6M',
                'slug' => 'speed-6m',
                'category' => 'semi_annual',
                'price' => 3328,
                'billing_cycle' => '6+1 months',
                'speed_mbps' => 40,
                'speed_label' => '40 Mbps · Unlimited',
                'validity' => 'Validity: 6 + 1 months',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 11,
            ],
            [
                'name' => 'Corporate · 6M',
                'slug' => 'corporate-6m',
                'category' => 'semi_annual',
                'price' => 7427,
                'billing_cycle' => '6+1 months',
                'speed_mbps' => 150,
                'speed_label' => '150 Mbps · Unlimited',
                'validity' => 'Validity: 6 + 1 months',
                'is_popular' => false,
                'badge_text' => null,
                'sort_order' => 12,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        $services = [
            // Services built around you
            [
                'title' => 'Fibre broadband (FTTH)',
                'slug' => 'fibre-broadband',
                'description' => 'Superfast DoT-licensed FTTH connectivity with 100% uptime focus for everyday browsing, streaming, and working from home.',
                'icon' => 'bi-wifi',
                'category' => 'service',
                'sort_order' => 1,
            ],
            [
                'title' => 'Enterprise leased line',
                'slug' => 'enterprise-leased-line',
                'description' => 'High-speed Corporate LAN and dedicated leased-line connectivity built for offices, SMEs, and business operations.',
                'icon' => 'bi-building',
                'category' => 'service',
                'sort_order' => 2,
            ],
            [
                'title' => 'IPTV & digital cable',
                'slug' => 'iptv-digital-cable',
                'description' => 'All-in-one HD IPTV (live TV, movies, sports & international channels on any device) and modern digital cable TV.',
                'icon' => 'bi-tv',
                'category' => 'service',
                'sort_order' => 3,
            ],
            [
                'title' => '24/7 support & online pay',
                'slug' => 'customer-support',
                'description' => 'Round-the-clock tech support, quick assistance, and Simply Pay Online so you never have to stand in a queue.',
                'icon' => 'bi-headset',
                'category' => 'service',
                'sort_order' => 4,
            ],
            // One network. Countless connections.
            [
                'title' => 'Homes',
                'slug' => 'audience-homes',
                'description' => 'Streaming, browsing and everyday life, all on a dependable fibre connection.',
                'icon' => 'bi-wifi',
                'category' => 'audience',
                'sort_order' => 1,
            ],
            [
                'title' => 'Businesses',
                'slug' => 'audience-businesses',
                'description' => 'Dedicated connectivity to help teams, offices and operations stay online.',
                'icon' => 'bi-building',
                'category' => 'audience',
                'sort_order' => 2,
            ],
            [
                'title' => 'Entertainment',
                'slug' => 'audience-entertainment',
                'description' => 'IPTV and digital cable that bring more to your screen.',
                'icon' => 'bi-tv',
                'category' => 'audience',
                'sort_order' => 3,
            ],
            // The AXOM Difference
            [
                'title' => 'Dependable by design',
                'slug' => 'diff-dependable',
                'description' => 'Stay connected for the everyday moments that matter, from streaming and browsing to work and learning.',
                'icon' => 'bi-shield-check',
                'category' => 'difference',
                'sort_order' => 1,
            ],
            [
                'title' => 'A solution for every need',
                'slug' => 'diff-solution',
                'description' => 'Choose from fibre broadband, enterprise connectivity and digital entertainment services.',
                'icon' => 'bi-lightning-charge',
                'category' => 'difference',
                'sort_order' => 2,
            ],
            [
                'title' => 'Support close to home',
                'slug' => 'diff-support',
                'description' => 'Get help with plans and services from a team focused on customers across Assam.',
                'icon' => 'bi-headset',
                'category' => 'difference',
                'sort_order' => 3,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }

        User::updateOrCreate(
            ['email' => 'admin@axom.co.in'],
            [
                'name' => 'AXOM Admin',
                'password' => Hash::make('AxomAdmin@2026'),
            ]
        );
    }
}
