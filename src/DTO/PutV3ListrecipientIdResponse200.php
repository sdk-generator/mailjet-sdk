<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ListrecipientIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ListrecipientIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ListrecipientIdResponse200Data $Data;

    public int $Total;
}
