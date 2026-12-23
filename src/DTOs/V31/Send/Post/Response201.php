<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V31\Send\Post;

use \MailjetSDK\Collections\PostSendV31Response201Messages;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public PostSendV31Response201Messages $Messages;
}
