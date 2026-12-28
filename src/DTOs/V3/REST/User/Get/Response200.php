<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\User\Get;

use \MailjetSDK\Collections\OutputUserArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputUserArray $Data;

    public int $Total;
}
