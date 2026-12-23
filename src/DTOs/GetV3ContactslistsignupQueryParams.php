<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactslistsignupQueryParams extends DTO
{
    public int $Contact;

    public int $ContactsList;

    public string $Domain;

    public string $Email;

    public int $Limit;

    public string $LocalPart;

    public int $MaxConfirmAt;

    public int $MaxSignupAt;

    public int $MinConfirmAt;

    public int $MinSignupAt;

    public int $Offset;

    public string $SignupIp;

    public string $Sort;

    public string $Source;

    public int $SourceID;

    public bool $countOnly;
}
