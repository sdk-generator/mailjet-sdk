<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3CampaigndraftResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3CampaigndraftResponse201 extends DTO
{
    public int $Count;

    public PostV3CampaigndraftResponse201Data $Data;

    public int $Total;
}
