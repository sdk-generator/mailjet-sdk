<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Myprofile\Get;

use \MailjetSDK\Collections\GetV3MyprofileResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3MyprofileResponse200Data $Data;

    public int $Total;
}
