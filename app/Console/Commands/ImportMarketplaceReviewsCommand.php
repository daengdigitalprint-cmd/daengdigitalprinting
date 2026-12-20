<?php

namespace App\Console\Commands;

use App\Models\MarketplaceReview;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportMarketplaceReviewsCommand extends Command
{
    protected $signature = 'reviews:import-marketplace {file : File JSON hasil salinan ulasan} {--source=shopee}';

    protected $description = 'Impor ulasan asli marketplace (mis. Shopee) ke produk website';

    /**
     * Format file: [{"product_id":17,"rating":4.9,"count":119,"reviews":[
     *   {"author":"nama","date":"2024-02-22 21:46","variation":"...","stars":5,"comment":"..."}]}]
     */
    public function handle(): int
    {
        $rows = json_decode((string) @file_get_contents($this->argument('file')), true);
        if (! is_array($rows)) {
            $this->error('File tidak bisa dibaca atau bukan JSON.');

            return self::FAILURE;
        }

        $source = (string) $this->option('source');
        $added = 0;

        DB::transaction(function () use ($rows, $source, &$added) {
            foreach ($rows as $row) {
                $product = Product::find((int) ($row['product_id'] ?? 0));
                if (! $product) {
                    $this->warn('Produk tidak ditemukan: ' . ($row['product_id'] ?? '?'));
                    continue;
                }

                $count = max(0, (int) ($row['count'] ?? 0));
                $product->forceFill([
                    'marketplace_rating' => $count > 0 ? round((float) $row['rating'], 1) : null,
                    'marketplace_rating_count' => $count,
                ])->save();

                foreach ($row['reviews'] ?? [] as $review) {
                    $stars = (int) ($review['stars'] ?? 0);
                    $comment = trim((string) ($review['comment'] ?? ''));
                    if ($stars < 1 || $stars > 5 || $comment === '' || empty($review['date'])) {
                        continue;
                    }

                    $model = MarketplaceReview::firstOrCreate([
                        'product_id' => $product->id,
                        'source' => $source,
                        'reviewer' => MarketplaceReview::maskName((string) ($review['author'] ?? '')),
                        'reviewed_at' => Carbon::parse($review['date']),
                    ], [
                        'rating' => $stars,
                        'comment' => mb_substr($comment, 0, 2000),
                        'variation' => mb_substr(trim((string) ($review['variation'] ?? '')), 0, 120) ?: null,
                    ]);
                    $added += $model->wasRecentlyCreated ? 1 : 0;
                }

                $this->line("{$product->id} {$product->name}: {$count} penilaian, " . $product->marketplaceReviews()->count() . ' ulasan');
            }
        });

        $this->info("{$added} ulasan baru diimpor.");

        return self::SUCCESS;
    }
}
