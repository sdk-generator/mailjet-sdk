<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputMetasender extends DTO
{
    public string $Description;

    public string $CreatedAt;

    public string $Email;

    public string $Filename;

    public int $ID;

    public bool $IsEnabled;
}
