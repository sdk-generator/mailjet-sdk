<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactslistQueryParams extends DTO
{
    public string $Address;

    public int $ExcludeID;

    public bool $IsDeleted;

    public int $Limit;

    public string $Name;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
