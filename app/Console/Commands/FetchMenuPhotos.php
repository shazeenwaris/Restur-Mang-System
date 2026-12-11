<?php

namespace App\Console\Commands;

use App\Models\MenuItem;
use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class FetchMenuPhotos extends Command
{
    protected $signature = 'menu:fetch-photos
        {--force : Replace photos that already exist}
        {--only= : Only this exact item name, e.g. --only="Daal Mash"}';

    protected $description = 'Download a food photo from Pixabay for every menu item';

    private const SEARCH_OVERRIDES = [
        'namkeen gosht' => 'mutton curry',
        'chicken white karahi' => 'creamy chicken curry',
        'seekh kabab' => 'seekh kebab',
        'malai boti' => 'chicken tikka skewers',
        'reshmi kabab' => 'chicken kebab skewers',
        'beef bihari boti' => 'beef kebab',
        'beef behari boti' => 'beef kebab',
        'mutton chops' => 'grilled lamb chops',
        'daal mash' => 'dal lentil curry',
        'daal fry' => 'dal tadka',
        'mixed vegetable' => 'indian vegetable curry',
        'chana masala' => 'chickpea curry',
        'plain rice' => 'basmati rice',
        'zeera rice' => 'jeera rice',
        'chicken pulao' => 'pulao rice',
        'plain naan' => 'naan bread',
        'roghni naan' => 'naan bread sesame',
        'tandoori roti' => 'roti flatbread',
        'lachha paratha' => 'paratha',
        'raita' => 'raita yogurt',
        'fresh salad' => 'green salad',
        'soft drink' => 'cola glass',
        'mineral water' => 'water glass',
        'fresh lime' => 'lime soda drink',
        'sweet lassi' => 'lassi',
        'salted lassi' => 'lassi',
        'doodh patti chai' => 'indian chai tea',
        'kashmiri chai' => 'pink tea',
        'mint margarita' => 'mint lemonade',
        'kheer' => 'rice pudding kheer',
        'kulfi falooda' => 'kulfi dessert',
        'hot & sour soup' => 'hot and sour soup',
        'chicken corn soup' => 'corn soup',
    ];

    public function handle(): int
    {
        $key = env('PIXABAY_API_KEY');

        if (! $key) {
            $this->error('Add PIXABAY_API_KEY=your_key to your .env file first.');

            return self::FAILURE;
        }

        $items = MenuItem::query()
            ->when($this->option('only'), fn ($q, $name) => $q->where('name', $name))
            ->unless(
                $this->option('force') || $this->option('only'),
                fn ($q) => $q->where(fn ($w) => $w->whereNull('image')->orWhere('image', ''))
            )
            ->orderBy('id')
            ->get();

        if ($items->isEmpty()) {
            $this->info('Nothing to do. All items already have photos (use --force to replace).');

            return self::SUCCESS;
        }

        $used = [];
        $failed = [];
        $saved = 0;

        $this->info("Fetching photos for {$items->count()} items...");

        foreach ($items as $item) {
            try {
                $photos = $this->findPhotos($key, $item, $used);

                if (! $photos) {
                    $failed[] = $item->name;
                    $this->warn("  x {$item->name}: no photo found");

                    continue;
                }

                [$id, $body] = $this->downloadFirst($photos);

                if ($body === null) {
                    $failed[] = $item->name;
                    $this->warn("  x {$item->name}: download failed");

                    continue;
                }

                $this->savePhoto($item, $body);

                $used[$id] = true;
                $saved++;
                $this->line("  ok {$item->name}");
            } catch (Throwable $e) {
                report($e);
                $failed[] = $item->name;
                $this->warn("  x {$item->name}: " . Str::limit($e->getMessage(), 80));
            }

            usleep(700000); // Pixabay allows about 100 requests per minute
        }

        $this->newLine();
        $this->info("{$saved} photos saved.");

        if ($failed) {
            $this->warn('No photo for: ' . implode(', ', $failed));
            $this->line('Run the command again to retry the missing ones.');
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    private function http(): PendingRequest
    {
        return Http::withOptions(['force_ip_resolve' => 'v4']) // avoids broken IPv6 routes
            ->withHeaders(['User-Agent' => 'Mozilla/5.0 (RestaurantDemo)'])
            ->connectTimeout(20)
            ->timeout(60)
            ->retry(2, 2000, throw: false);
    }

    /**
     * Try each candidate (small size first) until one downloads.
     *
     * @return array{0: int|null, 1: string|null}
     */
    private function downloadFirst(array $photos): array
    {
        foreach ($photos as $photo) {
            foreach ($photo['urls'] as $url) {
                try {
                    $response = $this->http()->get($url);

                    if ($response->successful()
                        && str_starts_with($response->header('Content-Type'), 'image/')) {
                        return [$photo['id'], $response->body()];
                    }
                } catch (Throwable $e) {
                    report($e);
                }
            }
        }

        return [null, null];
    }

    private function savePhoto(MenuItem $item, string $body): void
    {
        $path = 'menu/' . Str::slug($item->name) . '-' . $item->id . '.jpg';

        Storage::disk('public')->put($path, $body);

        $old = $item->image;
        $item->update(['image' => $path]);

        if ($old && $old !== $path && str_starts_with($old, 'menu/')) {
            Storage::disk('public')->delete($old);
        }
    }

    /**
     * Up to 3 candidate photos, unused ones first.
     */
    private function findPhotos(string $key, MenuItem $item, array $used): array
    {
        foreach ($this->queries($item) as [$query, $category]) {
            $params = [
                'key' => $key,
                'q' => Str::limit($query, 90, ''),
                'image_type' => 'photo',
                'orientation' => 'horizontal',
                'safesearch' => 'true',
                'order' => 'popular',
                'per_page' => 10,
            ];

            if ($category) {
                $params['category'] = 'food';
            }

            $response = $this->http()->get('https://pixabay.com/api/', $params);

            if (! $response->successful()) {
                continue;
            }

            $hits = collect($response->json('hits') ?? []);

            if ($hits->isEmpty()) {
                continue;
            }

            return $hits
                ->sortBy(fn (array $hit) => isset($used[$hit['id']]) ? 1 : 0)
                ->take(3)
                ->map(fn (array $hit) => [
                    'id' => $hit['id'],
                    'urls' => array_values(array_filter([
                        $hit['webformatURL'] ?? null,
                        $hit['largeImageURL'] ?? null,
                    ])),
                ])
                ->values()
                ->all();
        }

        return [];
    }

    private function queries(MenuItem $item): array
    {
        // "Chicken Karahi (Half)" -> "chicken karahi"
        $base = Str::lower(trim(preg_replace('/\s+/', ' ', preg_replace('/\(.*?\)/', ' ', $item->name))));
        $main = self::SEARCH_OVERRIDES[$base] ?? $base;

        return [
            [$main, true],
            [$main, false],
            [$base . ' indian food', false],
        ];
    }
}