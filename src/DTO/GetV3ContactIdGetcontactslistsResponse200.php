<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactIdGetcontactslistsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactIdGetcontactslistsResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactIdGetcontactslistsResponse200Data $Data;

    public int $Total;
}
