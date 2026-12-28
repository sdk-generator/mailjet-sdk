<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BaseCsvimport extends DTO
{
    public int $ErrTreshold;

    public string $ImportOptions;

    public string $Method;
}
