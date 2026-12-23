<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputContactslistVerifyData;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Summary extends DTO
{
    public stdClass $result;

    public stdClass $risk;
}
