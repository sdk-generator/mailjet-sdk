<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Schedule\Post;

use \MailjetSDK\Collections\PostV3CampaigndraftIdScheduleResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3CampaigndraftIdScheduleResponse201Data $Data;

    public int $Total;
}
