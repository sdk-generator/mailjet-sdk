<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Schedule\Get;

use \MailjetSDK\Collections\GetV3NewsletterIdScheduleResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3NewsletterIdScheduleResponse200Data $Data;

    public int $Total;
}
