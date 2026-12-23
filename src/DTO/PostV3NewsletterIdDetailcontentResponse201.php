<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3NewsletterIdDetailcontentResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3NewsletterIdDetailcontentResponse201 extends DTO
{
    public int $Count;

    public PostV3NewsletterIdDetailcontentResponse201Data $Data;

    public int $Total;
}
