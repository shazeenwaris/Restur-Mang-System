<?php

namespace App\Support;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Jab owner menu, category ya restaurant badle to Next.js ko batao ke apna cache naya kare
class NextRevalidate
{
    public static function register(): void
    {
        $byRestaurantId = fn ($model) => self::ping((int) $model->restaurant_id);

        MenuItem::saved($byRestaurantId);
        MenuItem::deleted($byRestaurantId);
        Category::saved($byRestaurantId);
        Category::deleted($byRestaurantId);

        Restaurant::saved(fn ($r) => self::ping((int) $r->id));
        Restaurant::deleted(fn ($r) => self::ping((int) $r->id));
    }

    public static function ping(int $restaurantId): void
    {
        $url = env('NEXT_URL');
        $secret = env('NEXT_REVALIDATE_SECRET');

        if (! $url || ! $secret || $restaurantId <= 0) {
            return;
        }

        try {
            $slug = DB::table('restaurants')->where('id', $restaurantId)->value('slug');
            if (! $slug) {
                return;
            }

            Http::timeout(2)->post(rtrim($url, '/') . '/api/revalidate', [
                'secret' => $secret,
                'slug' => $slug,
            ]);
        } catch (\Throwable $e) {
            // Next.js band ho to bhi admin ka kaam na ruke
            Log::warning('Next.js revalidate nahi ho saka: ' . $e->getMessage());
        }
    }
}
