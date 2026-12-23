<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateContactfilter extends DTO
{
    public string $Description;

    public string $Expression;

    public string $Name;

    public string $Status;
}
