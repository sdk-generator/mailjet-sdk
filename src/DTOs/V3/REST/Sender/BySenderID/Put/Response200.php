<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Sender\BySenderID\Put;

use \MailjetSDK\Collections\PutV3SenderIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3SenderIdResponse200Data $Data;

    public int $Total;
}
