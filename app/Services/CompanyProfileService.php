<?php

namespace App\Services;

use App\Models\CompanyProfile;

class CompanyProfileService
{
    /**
     * Profil perusahaan (isi database, atau isi bawaan config/company.php bila belum pernah diedit).
     */
    public function get(): CompanyProfile
    {
        return CompanyProfile::first() ?? new CompanyProfile(config('company'));
    }

    public function update(array $data): CompanyProfile
    {
        // Hanya ada satu baris profil: perbarui yang ada, atau buat pertama kali
        $profile = CompanyProfile::first() ?? new CompanyProfile;
        $profile->fill($data)->save();

        return $profile;
    }
}
