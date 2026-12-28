<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Openinformation\ByMessageID\Get;

use \MailjetSDK\Collections\OutputOpeninformationArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputOpeninformationArray $Data;

    public int $Total;
}
