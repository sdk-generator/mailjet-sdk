<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3CampaigndraftIdSendResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3CampaigndraftIdSendResponse201 extends DTO
{
    public int $Count;

    public PostV3CampaigndraftIdSendResponse201Data $Data;

    public int $Total;
}
