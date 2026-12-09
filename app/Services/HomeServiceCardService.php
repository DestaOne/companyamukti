<?php

namespace App\Services;

use App\Models\HomeServiceCard;
use App\Models\ServiceItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomeServiceCardService
{
    public function __construct(private ServiceItemService $serviceItemService) {}

    /**
     * Layanan untuk tiap card Home, diindeks nomor card (1..jumlah card).
     * Card yang belum dipilih di admin diisi layanan lain secara berurutan (terlama dulu).
     *
     * @return Collection<int, ServiceItem>
     */
    public function slots(): Collection
    {
        $chosen = HomeServiceCard::with('service.category')->get()->keyBy('position')->map->service;
        $fill = $this->serviceItemService->all()->sortBy('id')
            ->reject(fn (ServiceItem $service) => $chosen->contains('id', $service->id))
            ->values();

        return collect(range(1, $this->slotCount()))
            ->mapWithKeys(fn (int $position) => [$position => $chosen->get($position) ?? $fill->shift()])
            ->filter();
    }

    /**
     * Pilihan dropdown di admin: id => data singkat layanan (untuk pratinjau card).
     *
     * @return array<int, array<string, string|null>>
     */
    public function choices(): array
    {
        return $this->serviceItemService->all()->sortBy('id')->mapWithKeys(fn (ServiceItem $service) => [
            $service->id => [
                'title' => $service->title,
                'description' => $service->description,
                'image' => $service->image_url,
            ],
        ])->all();
    }

    /**
     * Data siap pakai untuk carousel layanan di Home publik (card layanan + card "lihat lainnya").
     *
     * @return list<array<string, mixed>>
     */
    public function forPublic(): array
    {
        $colors = config('home.service_cards.colors');

        $cards = $this->slots()->values()->map(fn (ServiceItem $service, int $i) => [
            'title' => $service->title,
            'description' => $service->description,
            'image' => $service->image_url,
            'url' => route('layanan.detail', $service->slug),
            'color' => $colors[$i % count($colors)],
        ])->all();

        $cards[] = ['title' => 'Lihat Layanan Lainnya', 'color' => 'bg-stone-800', 'more' => true];

        return $cards;
    }

    /**
     * @param  array<int, int|string>  $serviceIds  nomor card => id layanan
     */
    public function update(array $serviceIds): void
    {
        DB::transaction(function () use ($serviceIds) {
            foreach (range(1, $this->slotCount()) as $position) {
                if (isset($serviceIds[$position])) {
                    HomeServiceCard::updateOrCreate(['position' => $position], ['service_item_id' => $serviceIds[$position]]);
                }
            }
        });
    }

    public function slotCount(): int
    {
        return (int) config('home.service_cards.slots');
    }
}
