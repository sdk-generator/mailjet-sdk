<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\Send\Post;

use \MailjetSDK\Collections\PostSendV3Response201Sent;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public PostSendV3Response201Sent $Sent;
}
