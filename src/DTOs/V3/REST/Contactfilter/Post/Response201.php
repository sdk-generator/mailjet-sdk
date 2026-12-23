<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactfilter\Post;

use \MailjetSDK\Collections\PostV3ContactfilterResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3ContactfilterResponse201Data $Data;

    public int $Total;
}
