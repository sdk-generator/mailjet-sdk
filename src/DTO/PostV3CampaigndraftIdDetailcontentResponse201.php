<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3CampaigndraftIdDetailcontentResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3CampaigndraftIdDetailcontentResponse201 extends DTO
{
    public int $Count;

    public PostV3CampaigndraftIdDetailcontentResponse201Data $Data;

    public int $Total;
}
