<?php

namespace App\Services;

class TentangService
{
    public function __construct(private HomeSectionService $homeSectionService, private CompanyProfileService $companyProfileService) {}

    /**
     * Data untuk halaman Tentang: bagian yang bisa diedit di admin, daftar misi, dan kontak.
     *
     * @return array<string, mixed>
     */
    public function data(): array
    {
        $company = $this->companyProfileService->get();
        $background = $this->homeSectionService->find('tentang-background');
        $mission = $this->homeSectionService->find('tentang-mission');

        return [
            'company' => $company,
            'hero' => $this->homeSectionService->find('tentang-hero'),
            'background' => $background,
            'backgroundParagraphs' => $this->split($background->description, '/\R{2,}/'),
            'vision' => $this->homeSectionService->find('tentang-vision'),
            'missionHeading' => $mission,
            'missions' => $this->split($mission->description, '/\R+/'),
            'cta' => $this->homeSectionService->find('tentang-cta'),
            'contacts' => [
                ['label' => 'Alamat', 'value' => $company->address, 'href' => 'https://www.google.com/maps/search/?api=1&query='.urlencode($company->address), 'icon' => 'M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z'],
                ['label' => 'Email', 'value' => $company->email, 'href' => 'mailto:'.$company->email, 'icon' => 'M3 6h18v12H3V6Zm0 0 9 7 9-7'],
                ['label' => 'Telepon', 'value' => $company->phone, 'href' => 'tel:'.$company->phone_href, 'icon' => 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z'],
            ],
        ];
    }

    /**
     * Teks bebas dipecah menjadi daftar (paragraf atau baris), bagian kosong dibuang.
     *
     * @return list<string>
     */
    private function split(?string $text, string $pattern): array
    {
        return array_values(array_filter(array_map('trim', preg_split($pattern, (string) $text))));
    }
}
