<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactmetadata extends DTO
{
    public string $Datatype;

    #[Required]
    public string $Name;

    public string $NameSpace;
}
