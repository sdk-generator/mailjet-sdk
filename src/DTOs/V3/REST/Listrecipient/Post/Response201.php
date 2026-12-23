<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Listrecipient\Post;

use \MailjetSDK\Collections\PostV3ListrecipientResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3ListrecipientResponse201Data $Data;

    public int $Total;
}
