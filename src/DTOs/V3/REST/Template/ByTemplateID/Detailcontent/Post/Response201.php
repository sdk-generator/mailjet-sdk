<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Post;

use \MailjetSDK\Collections\PostV3TemplateIdDetailcontentResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3TemplateIdDetailcontentResponse201Data $Data;

    public int $Total;
}
