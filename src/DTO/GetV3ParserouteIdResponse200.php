<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ParserouteIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ParserouteIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ParserouteIdResponse200Data $Data;

    public int $Total;
}
