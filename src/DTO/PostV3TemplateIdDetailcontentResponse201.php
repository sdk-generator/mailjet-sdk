<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3TemplateIdDetailcontentResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3TemplateIdDetailcontentResponse201 extends DTO
{
    public int $Count;

    public PostV3TemplateIdDetailcontentResponse201Data $Data;

    public int $Total;
}
