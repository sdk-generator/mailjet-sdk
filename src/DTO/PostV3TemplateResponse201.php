<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3TemplateResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3TemplateResponse201 extends DTO
{
    public int $Count;

    public PostV3TemplateResponse201Data $Data;

    public int $Total;
}
