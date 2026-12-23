<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ParserouteIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ParserouteIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ParserouteIdResponse200Data $Data;

    public int $Total;
}
