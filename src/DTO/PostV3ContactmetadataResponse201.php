<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactmetadataResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactmetadataResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactmetadataResponse201Data $Data;

    public int $Total;
}
