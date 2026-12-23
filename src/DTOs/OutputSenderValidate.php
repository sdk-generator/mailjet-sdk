<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputSenderValidate extends DTO
{
    public string $Errors;

    public string $GlobalError;

    public string $ValidationMethod;
}
