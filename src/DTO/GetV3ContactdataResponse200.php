<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactdataResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactdataResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactdataResponse200Data $Data;

    public int $Total;
}
