<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactdata\ByContactID\Get;

use \MailjetSDK\Collections\OutputContactdataArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputContactdataArray $Data;

    public int $Total;
}
