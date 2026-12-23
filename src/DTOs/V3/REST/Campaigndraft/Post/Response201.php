<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\Post;

use \MailjetSDK\Collections\PostV3CampaigndraftResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3CampaigndraftResponse201Data $Data;

    public int $Total;
}
