<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Sender\BySenderID\Validate\Post;

use \MailjetSDK\Collections\PostV3SenderIdValidateResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3SenderIdValidateResponse201Data $Data;

    public int $Total;
}
