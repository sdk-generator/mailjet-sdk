<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Openinformation\Get;

use \MailjetSDK\Collections\GetV3OpeninformationResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3OpeninformationResponse200Data $Data;

    public int $Total;
}
