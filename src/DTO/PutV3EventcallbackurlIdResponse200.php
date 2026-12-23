<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3EventcallbackurlIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3EventcallbackurlIdResponse200 extends DTO
{
    public int $Count;

    public PutV3EventcallbackurlIdResponse200Data $Data;

    public int $Total;
}
