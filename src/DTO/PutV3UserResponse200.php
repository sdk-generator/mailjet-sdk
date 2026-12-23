<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3UserResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3UserResponse200 extends DTO
{
    public int $Count;

    public PutV3UserResponse200Data $Data;

    public int $Total;
}
