<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Schedule\Post;

use \MailjetSDK\Collections\PostV3NewsletterIdScheduleResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3NewsletterIdScheduleResponse201Data $Data;

    public int $Total;
}
