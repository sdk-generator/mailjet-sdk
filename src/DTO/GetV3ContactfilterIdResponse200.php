<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactfilterIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactfilterIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactfilterIdResponse200Data $Data;

    public int $Total;
}
