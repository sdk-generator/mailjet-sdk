<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3MyprofileResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3MyprofileResponse200 extends DTO
{
    public int $Count;

    public PutV3MyprofileResponse200Data $Data;

    public int $Total;
}
