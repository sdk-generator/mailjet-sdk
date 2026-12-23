<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateContactmetadata extends DTO
{
    public string $Datatype;

    public string $Name;
}
