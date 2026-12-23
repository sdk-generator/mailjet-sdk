<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactdataIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactdataIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactdataIdResponse200Data $Data;

    public int $Total;
}
