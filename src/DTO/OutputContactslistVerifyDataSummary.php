<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutputContactslistVerifyDataSummary extends DTO
{
    public stdClass $result;

    public stdClass $risk;
}
