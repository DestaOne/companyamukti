<?php

namespace App\Services;

class SeoService
{
    public function __construct(
        private CompanyProfileService $companyProfileService,
        private BrandService $brandService,
        private ServiceItemService $serviceItemService,
    ) {}

    /**
     * Data terstruktur schema.org (Organization) agar mesin pencari mengenali identitas dan kontak perusahaan.
     *
     * @return array<string, mixed>
     */
    public function organizationSchema(): array
    {
        $company = $this->companyProfileService->get();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('company.name'),
            'url' => url('/'),
            'logo' => $this->brandService->url('navbar_logo'),
            'email' => $company->email,
            'telephone' => $company->phone_href,
            'address' => $company->address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $company->address,
                'addressCountry' => 'ID',
            ] : null,
        ]);
    }

    /**
     * Semua halaman publik untuk sitemap.xml: halaman tetap dan detail tiap layanan.
     *
     * @return list<array{loc: string, lastmod: ?string}>
     */
    public function sitemapUrls(): array
    {
        $pages = collect(['home', 'layanan', 'tentang', 'galeri'])
            ->map(fn (string $route) => ['loc' => route($route), 'lastmod' => null]);

        $services = $this->serviceItemService->sitemapList()
            ->map(fn ($service) => [
                'loc' => route('layanan.detail', $service->slug),
                'lastmod' => $service->updated_at?->toDateString(),
            ]);

        return $pages->concat($services)->values()->all();
    }
}
