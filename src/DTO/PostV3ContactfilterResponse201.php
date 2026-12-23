<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactfilterResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactfilterResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactfilterResponse201Data $Data;

    public int $Total;
}
