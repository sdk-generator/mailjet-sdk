<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ContactIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ContactIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ContactIdResponse200Data $Data;

    public int $Total;
}
