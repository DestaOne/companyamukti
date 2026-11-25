<?php

namespace App\Services;

class DashboardService
{
    public function __construct(private LayananService $layananService, private GaleriService $galeriService) {}

    /**
     * Data ringkasan untuk halaman Overview.
     *
     * @return array<string, mixed>
     */
    public function overview(): array
    {
        $messages = $this->recentMessages();

        return [
            'services' => $this->layananService->recent(10),
            'serviceCount' => $this->layananService->count(),
            'galleryCount' => $this->galeriService->count(),
            'messages' => $messages,
            'unreadCount' => count(array_filter($messages, fn (array $message) => $message['unread'])),
        ];
    }

    /**
     * Placeholder: pesan masuk belum tersimpan di database.
     *
     * @return list<array>
     */
    private function recentMessages(): array
    {
        $messages = [
            ['name' => 'Budi Santoso', 'text' => 'Selamat siang, apakah tersedia pembelian grosir untuk produk makanan?', 'time' => '10 menit lalu', 'unread' => true],
            ['name' => 'Ayu Lestari', 'text' => 'Mohon info daftar harga perlengkapan rumah tangga.', 'time' => '2 jam lalu', 'unread' => true],
            ['name' => 'Komang Putra', 'text' => 'Apakah bisa pengiriman ke luar Bali?', 'time' => 'Kemarin', 'unread' => false],
            ['name' => 'Rina Wijaya', 'text' => 'Terima kasih, barang sudah sampai dengan baik.', 'time' => '2 hari lalu', 'unread' => false],
        ];

        return array_map(fn (array $message) => $message + ['initial' => mb_strtoupper(mb_substr($message['name'], 0, 1))], $messages);
    }
}
