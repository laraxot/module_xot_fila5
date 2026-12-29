<?php

declare(strict_types=1);

namespace Modules\Xot\Company;

/** Profilo ditta da config('company.*'): vuoto onesto se non configurato. */
final readonly class CompanyProfileData
{
    public function __construct(
        public string $legalName = '',
        public string $vatNumber = '',
        public string $taxCode = '',
        public string $address = '',
        public string $phone = '',
        public string $email = '',
    ) {
    }

    /** @return array<string, string> */
    public function toSupplierArray(): array
    {
        return [
            'legal_name' => $this->legalName,
            'vat_number' => $this->vatNumber,
            'tax_code' => $this->taxCode,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
        ];
    }
}
