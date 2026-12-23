<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactdataQueryParams extends DTO
{
    public int $Campaign;

    public string $ContactEmail;

    public int $ContactsList;

    public string $Fields;

    public string $LastActivityAt;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
