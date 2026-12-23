<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Listrecipient\Get;

use \MailjetSDK\Collections\GetV3ListrecipientResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ListrecipientResponse200Data $Data;

    public int $Total;
}
