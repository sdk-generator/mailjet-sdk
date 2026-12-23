<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3OpeninformationResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3OpeninformationResponse200 extends DTO
{
    public int $Count;

    public GetV3OpeninformationResponse200Data $Data;

    public int $Total;
}
