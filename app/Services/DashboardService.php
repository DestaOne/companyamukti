<?php

namespace App\Services;

class DashboardService
{
    public function __construct(
        private LayananService $layananService,
        private GaleriService $galeriService,
        private MessageService $messageService,
    ) {}

    /**
     * Data ringkasan untuk halaman Overview.
     *
     * @return array<string, mixed>
     */
    public function overview(): array
    {
        return [
            'services' => $this->layananService->recent(10),
            'serviceCount' => $this->layananService->count(),
            'galleryCount' => $this->galeriService->count(),
            'messages' => $this->messageService->recent(4),
            'unreadCount' => $this->messageService->unreadCount(),
        ];
    }
}
