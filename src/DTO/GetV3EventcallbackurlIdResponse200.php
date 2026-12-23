<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3EventcallbackurlIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3EventcallbackurlIdResponse200 extends DTO
{
    public int $Count;

    public GetV3EventcallbackurlIdResponse200Data $Data;

    public int $Total;
}
