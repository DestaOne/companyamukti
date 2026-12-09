<?php

namespace App\Services;

class DashboardService
{
    public function __construct(
        private ServiceItemService $serviceItemService,
        private GalleryPhotoService $galleryPhotoService,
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
            'services' => $this->serviceItemService->recent(10),
            'serviceCount' => $this->serviceItemService->count(),
            'galleryCount' => $this->galleryPhotoService->count(),
            'messages' => $this->messageService->recent(4),
            'unreadCount' => $this->messageService->unreadCount(),
        ];
    }
}
