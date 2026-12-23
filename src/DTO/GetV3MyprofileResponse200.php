<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MyprofileResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MyprofileResponse200 extends DTO
{
    public int $Count;

    public GetV3MyprofileResponse200Data $Data;

    public int $Total;
}
