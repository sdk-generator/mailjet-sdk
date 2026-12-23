<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MetasenderIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MetasenderIdResponse200 extends DTO
{
    public int $Count;

    public GetV3MetasenderIdResponse200Data $Data;

    public int $Total;
}
