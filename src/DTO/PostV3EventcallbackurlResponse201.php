<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3EventcallbackurlResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3EventcallbackurlResponse201 extends DTO
{
    public int $Count;

    public PostV3EventcallbackurlResponse201Data $Data;

    public int $Total;
}
