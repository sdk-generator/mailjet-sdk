<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Schedule\Post;

use \MailjetSDK\Collections\OutputNewsletterScheduleArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputNewsletterScheduleArray $Data;

    public int $Total;
}
