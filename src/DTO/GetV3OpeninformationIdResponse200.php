<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3OpeninformationIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3OpeninformationIdResponse200 extends DTO
{
    public int $Count;

    public GetV3OpeninformationIdResponse200Data $Data;

    public int $Total;
}
