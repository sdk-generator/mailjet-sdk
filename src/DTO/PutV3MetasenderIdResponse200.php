<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3MetasenderIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3MetasenderIdResponse200 extends DTO
{
    public int $Count;

    public PutV3MetasenderIdResponse200Data $Data;

    public int $Total;
}
