<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Seo;

use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * /.well-known/security.txt (RFC 9116).
 *
 * Il contatto non si inventa: arriva da SECURITY_TXT_CONTACT (config app.security_contact),
 * mailbox reale approvata dal titolare (D7, Marco 2026-12-25). Senza contatto, o con il
 * segnaposto di .env.example rimasto tale, il file resta servito senza Contact: mai
 * pubblicare un indirizzo finto come se fosse il canale di segnalazione.
 */
final class GetSecurityTxtAction
{
    use QueueableAction;

    public function execute(): Response
    {
        $lines = [];

        $contact = config('app.security_contact');
        if (is_string($contact)) {
            $contact = trim($contact);
            $isPlaceholder = str_contains($contact, 'DA-COMPILARE') || str_contains($contact, 'example.invalid');
            if ($contact !== '' && ! $isPlaceholder) {
                $lines[] = 'Contact: '.$contact;
            }
        }

        $lines[] = 'Expires: '.now()->addYear()->utc()->format('Y-m-d\TH:i:s\Z');
        $lines[] = 'Preferred-Languages: it, en';
        $lines[] = 'Canonical: '.url('/.well-known/security.txt');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
