<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateMyprofile extends DTO
{
    public string $AddressCity;

    public string $AddressCountry;

    public string $AddressPostalCode;

    public string $AddressState;

    public string $AddressStreet;

    public string $BillingEmail;

    public string $BirthdayAt;

    public string $CompanyName;

    public string $CompanyNumOfEmployees;

    public string $ContactPhone;

    public int $EstimatedVolume;

    public string $Features;

    public string $Firstname;

    public int $Industry;

    public string $JobTitle;

    public string $Lastname;

    public string $VATNumber;

    public string $Website;
}
