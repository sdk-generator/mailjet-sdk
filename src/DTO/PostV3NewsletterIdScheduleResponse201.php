<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3NewsletterIdScheduleResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3NewsletterIdScheduleResponse201 extends DTO
{
    public int $Count;

    public PostV3NewsletterIdScheduleResponse201Data $Data;

    public int $Total;
}
