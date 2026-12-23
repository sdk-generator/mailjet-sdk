<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ApikeyResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ApikeyResponse201 extends DTO
{
    public int $Count;

    public PostV3ApikeyResponse201Data $Data;

    public int $Total;
}
