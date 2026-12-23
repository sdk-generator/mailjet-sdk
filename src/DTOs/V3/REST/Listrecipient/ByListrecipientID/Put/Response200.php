<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Listrecipient\ByListrecipientID\Put;

use \MailjetSDK\Collections\PutV3ListrecipientIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3ListrecipientIdResponse200Data $Data;

    public int $Total;
}
