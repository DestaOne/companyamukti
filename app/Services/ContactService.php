<?php

namespace App\Services;

class ContactService
{
    public function __construct(
        private MessageService $messageService,
        private CompanyProfileService $companyProfileService,
    ) {}

    /**
     * Simpan pesan ke dashboard admin, lalu siapkan tautan email berisi pesan yang sama
     * (Gmail web untuk desktop, aplikasi email untuk handphone) agar pengunjung bisa mengirimnya langsung.
     *
     * @return array{gmail: string, mailto: string}
     */
    public function send(array $data): array
    {
        $this->messageService->store([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'body' => $data['message'],
        ]);

        return $this->mailLinks($data);
    }

    private function mailLinks(array $data): array
    {
        $to = $this->companyProfileService->get()->email;
        $subject = rawurlencode($data['subject']);
        $body = rawurlencode("Nama: {$data['name']}\nTelepon: {$data['phone']}\nEmail: {$data['email']}\n\n{$data['message']}");

        return [
            'gmail' => "https://mail.google.com/mail/?view=cm&fs=1&to={$to}&su={$subject}&body={$body}",
            'mailto' => "mailto:{$to}?subject={$subject}&body={$body}",
        ];
    }
}
