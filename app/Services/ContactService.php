<?php

namespace App\Services;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    public function __construct(private CompanyProfileService $companyProfileService) {}

    public function send(array $data): void
    {
        Mail::to($this->companyProfileService->get()->email)->send(
            new ContactMessage($data['name'], $data['phone'], $data['email'], $data['subject'], $data['message'])
        );
    }
}
