<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\Post;

use \MailjetSDK\Collections\PostV3TemplateResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3TemplateResponse201Data $Data;

    public int $Total;
}
