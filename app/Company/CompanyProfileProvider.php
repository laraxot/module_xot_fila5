<?php

declare(strict_types=1);

namespace Modules\Xot\Company;

/**
 * Profilo ditta corrente da config della base (company.*).
 * Sostituisce il riferimento morto Modules\Platform\Company.
 */
final class CompanyProfileProvider
{
    public function current(): CompanyProfileData
    {
        $get = static fn (string $key): string => is_string(config('company.'.$key)) ? (string) config('company.'.$key) : '';

        return new CompanyProfileData(
            legalName: $get('legal_name'),
            vatNumber: $get('vat_number'),
            taxCode: $get('tax_code'),
            address: $get('address'),
            phone: $get('phone'),
            email: $get('email'),
        );
    }

    public function logoDataUri(): ?string
    {
        $logo = config('company.logo_data_uri');

        return is_string($logo) && $logo !== '' ? $logo : null;
    }
}
