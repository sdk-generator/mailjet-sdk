<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContactmetadata extends DTO
{
    public string $Datatype;

    public int $ID;

    public string $Name;

    public string $NameSpace;
}
