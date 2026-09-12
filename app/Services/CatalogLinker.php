<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Product;

class CatalogLinker
{
    public function linkAll(): array
    {
        $result = [];

        foreach ($this->rules() as $handle => $needles) {
            $collection = Collection::query()->where('handle', $handle)->first();

            if (! $collection) {
                continue;
            }

            $ids = Product::query()
                ->when($handle !== 'brasileirao', function ($query) {
                    $query->where(function ($query) {
                        $query->whereNull('type')
                            ->orWhere('type', 'not like', '%futebol%');
                    });
                })
                ->where(function ($query) use ($needles) {
                    foreach ($needles as $needle) {
                        $query->orWhere('title', 'like', '%'.$needle.'%')
                            ->orWhere('vendor', 'like', '%'.$needle.'%')
                            ->orWhere('type', 'like', '%'.$needle.'%');
                    }
                })
                ->pluck('id');

            $existing = $collection->products()->pluck('products.id');
            $merged = $existing->merge($ids)->unique()->values();

            $sync = [];
            foreach ($merged as $index => $id) {
                $sync[$id] = ['position' => $index];
            }

            $collection->products()->sync($sync);
            $result[$handle] = count($sync);
        }

        return $result;
    }

    private function rules(): array
    {
        return [
            'pronta-entrega' => ['Pronta Entrega'],
            'nike' => ['Nike'],
            'dunk' => ['Dunk'],
            'slide-nike-mind' => ['Mind'],
            'air-force-1' => ['Air Force'],
            'shox' => ['Shox'],
            'air-max' => ['Air Max'],
            'air-max-scorpion' => ['Scorpion'],
            'tn' => [' TN', 'Tuned', 'Air Max Plus'],
            'air-max-90' => ['Air Max 90'],
            'nike-air-max-97' => ['Air Max 97'],
            'nocta' => ['Nocta'],
            'sacai' => ['Sacai'],
            'uptempo' => ['Uptempo'],
            'zoom-fly' => ['Zoom Fly'],
            'vomero-premium' => ['Vomero'],
            'metcon' => ['Metcon'],
            'new-balance' => ['New Balance'],
            'new-balance-530' => ['530'],
            'new-balance-550' => ['550'],
            'new-balance-740' => ['740'],
            'new-balance-9060' => ['9060'],
            'new-balance-1000' => ['1000'],
            'new-balance-1906' => ['1906'],
            'new-balance-2002r' => ['2002'],
            'new-balance-204l' => ['204L'],
            'jordan' => ['Jordan'],
            'jordan-1-high' => ['Jordan 1 High', 'Jordan 1 Retro High'],
            'jordan-1-low' => ['Jordan 1 Low', 'Jordan 1 Retro Low'],
            'jordan-3' => ['Jordan 3'],
            'jordan-7' => ['Jordan 4'],
            'jordan-5' => ['Jordan 5'],
            'jordan-6' => ['Jordan 6'],
            'jordan-11' => ['Jordan 11'],
            'jordan-12' => ['Jordan 12'],
            'adidas' => ['Adidas', 'Yeezy', 'Samba', 'Campus', 'Gazelle', 'Spezial', 'Adizero', 'Ultraboost'],
            'ultra-boost' => ['Ultra Boost', 'Ultraboost'],
            'adizero' => ['Adizero'],
            'bad-bunny' => ['Bad Bunny', 'Campus Light'],
            'adidas-campus-00-s' => ['Campus'],
            'gazelle' => ['Gazelle'],
            'adidas-sl-72' => ['SL 72', 'SL72'],
            'samba' => ['Samba'],
            'sambae' => ['Sambae'],
            'yeezy' => ['Yeezy'],
            '350' => ['350'],
            '380' => ['380'],
            '450' => ['450'],
            'yeezy-500' => ['Yeezy 500'],
            'yeezy-700' => ['Yeezy 700'],
            'foam' => ['Foam'],
            'spezial' => ['Spezial'],
            'birkenstock' => ['Birkenstock'],
            'asics' => ['Asics', 'ASICS', 'Onitsuka'],
            'puma' => ['Puma'],
            'travis-scott' => ['Travis'],
            'off-white' => ['Off-White', 'Off White'],
            'salomon' => ['Salomon'],
            'balenciaga' => ['Balenciaga'],
            'louis-vuitton' => ['Louis Vuitton', 'LV Trainer', 'LV '],
            'alexander-mcqueen' => ['Mcqueen', 'McQueen'],
            'stussy' => ['Stussy'],
            'on-running-cloudtilt' => ['On Running', 'Cloudtilt'],
            'golden-goose' => ['Golden Goose'],
            'esporte' => ['Kayano', 'Vomero', 'Ultraboost', 'Adizero', 'Metcon', 'Invincible', 'Zoom Fly'],
            'the-north-face' => ['North Face'],
            'corteiz' => ['Corteiz'],
            'onitsuka' => ['Onitsuka'],
            'brasileirao' => ['Camisa de futebol', 'Short de futebol'],
            'frontpage' => ['Dunk', '9060', '530', 'Cloudtilt'],
            'lancamentos' => ['Pronta Entrega', 'Samba', 'Shox', 'Mind'],
            'trending-sneakers' => ['Dunk', 'Shox', 'Vomero', 'Birkenstock', 'Kayano', 'Cloudtilt', '530'],
        ];
    }
}
