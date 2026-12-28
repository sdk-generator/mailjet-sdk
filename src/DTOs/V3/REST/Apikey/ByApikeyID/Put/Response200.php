<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Apikey\ByApikeyID\Put;

use \MailjetSDK\Collections\OutputApikeyArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputApikeyArray $Data;

    public int $Total;
}
