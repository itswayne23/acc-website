<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessConnectionInquiry;
use App\Models\Inquiry;
use App\Models\Plan;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Throwable;

class SiteController extends Controller
{
    private const CACHE_TTL_SECONDS = 300;

    public function homeData(): JsonResponse
    {
        $payload = $this->rememberWithRedisFallback('axom:home_data', function () {
            $plans = Plan::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $services = Service::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            return [
                'plans' => $plans,
                'services' => $services->where('category', 'service')->values(),
                'audiences' => $services->where('category', 'audience')->values(),
                'differences' => $services->where('category', 'difference')->values(),
                'contact' => [
                    'phones' => '1800 889 3188 (Toll Free) / +91 7099096087 / +91 7099096085',
                    'primary_tel' => '18008893188',
                    'iptv_phones' => '+91 7086086087 | +011 69290993 | +91 8258003999',
                    'email' => 'support@axom.co.in',
                    'address' => '4th Floor, Surya Tower, Dr. B. Baruah Road, Ulubari, Guwahati - 781007, Assam, India',
                    'support_hours' => '24/7 Round-the-Clock Tech Support',
                    'nodal_officer' => [
                        'name' => 'Avik Ghosh',
                        'email' => 'avik.ghosh@axom.co.in',
                        'phone' => '0361-7111557 / 0361-7111556',
                    ],
                    'help_url' => '#support',
                    'contact_url' => '#contact',
                    'portal_url' => 'https://ebiz.axom.co.in/',
                    'plans_url' => '#plans',
                    'about_url' => '#about',
                ],
                'about' => [
                    'headline' => 'To become a leading value-adding resource for our clients.',
                    'summary' => 'Welcome to the world of high-speed internet by AXOM ISPL — a leading and innovative ICT and Internet Service Provider (ISP) licensed by the Department of Telecommunication (DoT), delivering high-speed broadband through its cable and fibre network to homes and Corporate LANs across Ulubari, Guwahati and Assam.',
                    'founder' => [
                        'name' => 'Sanjiv Narain',
                        'role' => 'Founder',
                    ],
                    'stats' => [
                        ['value' => '321+', 'label' => 'Clients'],
                        ['value' => '485+', 'label' => 'Projects Done'],
                        ['value' => '4.7', 'label' => 'Client Ratings'],
                        ['value' => '10+', 'label' => 'Years Experience'],
                    ],
                    'pillars' => [
                        [
                            'title' => 'Our Vision',
                            'body' => 'To maintain our high level of quality services so we remain the best and preferred Internet Service Provider in Ulubari, Guwahati — achieving sustained services that consistently satisfy customer expectations.',
                        ],
                        [
                            'title' => 'Our Mission',
                            'body' => 'To surpass customer needs by providing reliable services with readily available support, delivering complete, high-quality internet solutions through sensible and cost-effective technologies.',
                        ],
                        [
                            'title' => 'Our Motto',
                            'body' => 'Offering the fastest, most consistent and unparalleled internet experience through the latest fiber broadband technology — with truly unlimited and monthly FUP plans.',
                        ],
                    ],
                    'partners' => [
                        'NE News — Voice of North-East',
                        'Rengoni TV',
                        'PFTI (Prag Film & Television Institute)',
                        'Axom Motors',
                        'Axom Cars',
                        'ISUZU',
                    ],
                ],
                'faqs' => [
                    [
                        'q' => 'How do I book a new AXOM fibre broadband, IPTV, or Cable TV connection?',
                        'a' => 'Click "Book Now!" anywhere on the site or "Choose plan" on any broadband package. Submit your name, phone number, and area in Assam—our team will confirm feasibility and schedule installation.',
                    ],
                    [
                        'q' => 'Can I pay my AXOM broadband bill online?',
                        'a' => 'Yes. With Simply Pay Online via the My Account / Sign In portal, you can pay your subscription bills online anytime without standing in a queue.',
                    ],
                    [
                        'q' => 'Who should I contact for IPTV enquiries or 24/7 technical support?',
                        'a' => 'For 24/7 broadband and cable support, call 1800 889 3188 (Toll Free) or +91 7099096087 / 7099096085, or email support@axom.co.in. For IPTV enquiries, call +91 7086086087, +011 69290993, or +91 8258003999.',
                    ],
                    [
                        'q' => 'Who is the Nodal Officer for grievance redressal?',
                        'a' => 'You can reach our Nodal Officer, Avik Ghosh, at avik.ghosh@axom.co.in or 0361-7111557 / 0361-7111556.',
                    ],
                ],
            ];
        });

        return response()->json($payload);
    }

    public function plans(Request $request): JsonResponse
    {
        $category = $request->query('category');
        $cacheKey = 'axom:plans:' . ($category ?: 'all');

        $plans = $this->rememberWithRedisFallback($cacheKey, function () use ($category) {
            return Plan::query()
                ->where('is_active', true)
                ->when($category && $category !== 'all', fn ($q) => $q->where('category', $category))
                ->orderBy('sort_order')
                ->get();
        });

        return response()->json(['plans' => $plans]);
    }

    public function storeInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'city_area' => ['required', 'string', 'max:120'],
            'service_type' => ['required', 'string', 'in:Broadband,Enterprise Leased Line,IPTV,Digital Cable TV'],
            'plan_id' => ['nullable', 'integer', 'exists:plans,id'],
            'address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry = Inquiry::create($validated);

        try {
            ProcessConnectionInquiry::dispatch($inquiry)->onConnection('redis');
        } catch (Throwable $e) {
            Log::warning('Redis queue unavailable, falling back to sync dispatch', [
                'error' => $e->getMessage(),
                'inquiry_id' => $inquiry->id,
            ]);
            ProcessConnectionInquiry::dispatchSync($inquiry);
        }

        return response()->json([
            'message' => 'Thank you! Your connection request has been received. Our Assam support team will reach out shortly.',
            'inquiry' => $inquiry->load('plan'),
        ], 201);
    }

    public function health(): JsonResponse
    {
        $dbOk = false;
        $redisOk = false;

        try {
            DB::connection()->getPdo();
            $dbOk = true;
        } catch (Throwable) {
            $dbOk = false;
        }

        try {
            Redis::connection()->ping();
            $redisOk = true;
        } catch (Throwable) {
            $redisOk = false;
        }

        return response()->json([
            'status' => $dbOk ? 'ok' : 'degraded',
            'mariadb' => $dbOk,
            'redis' => $redisOk,
        ], $dbOk ? 200 : 503);
    }

    /**
     * Cache via Redis when available, falling back cleanly to direct query if Redis is offline.
     */
    private function rememberWithRedisFallback(string $key, callable $callback): mixed
    {
        try {
            return Cache::store('redis')->remember($key, self::CACHE_TTL_SECONDS, $callback);
        } catch (Throwable $e) {
            Log::warning('Redis cache unavailable, serving directly from MariaDB', [
                'key' => $key,
                'error' => $e->getMessage(),
            ]);

            return $callback();
        }
    }
}
