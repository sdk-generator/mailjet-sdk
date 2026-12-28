<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Listrecipient\ByListrecipientID\Put;

use \MailjetSDK\Collections\OutputListrecipientArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputListrecipientArray $Data;

    public int $Total;
}
