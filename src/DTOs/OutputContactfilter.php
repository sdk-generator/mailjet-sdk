<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContactfilter extends DTO
{
    public string $Description;

    public string $Expression;

    public string $Name;

    public int $ID;

    public string $Status;
}
