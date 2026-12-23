<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3CampaigndraftIdTestResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3CampaigndraftIdTestResponse201 extends DTO
{
    public int $Count;

    public PostV3CampaigndraftIdTestResponse201Data $Data;

    public int $Total;
}
