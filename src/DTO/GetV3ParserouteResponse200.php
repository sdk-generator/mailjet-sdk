<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ParserouteResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ParserouteResponse200 extends DTO
{
    public int $Count;

    public GetV3ParserouteResponse200Data $Data;

    public int $Total;
}
