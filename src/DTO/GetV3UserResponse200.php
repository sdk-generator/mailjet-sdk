<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3UserResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3UserResponse200 extends DTO
{
    public int $Count;

    public GetV3UserResponse200Data $Data;

    public int $Total;
}
