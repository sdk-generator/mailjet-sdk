<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ContactfilterIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ContactfilterIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ContactfilterIdResponse200Data $Data;

    public int $Total;
}
