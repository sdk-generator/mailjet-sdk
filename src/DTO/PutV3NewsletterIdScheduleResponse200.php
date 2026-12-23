<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3NewsletterIdScheduleResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3NewsletterIdScheduleResponse200 extends DTO
{
    public int $Count;

    public PutV3NewsletterIdScheduleResponse200Data $Data;

    public int $Total;
}
