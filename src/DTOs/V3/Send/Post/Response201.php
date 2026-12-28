<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\Send\Post;

use \MailjetSDK\Collections\OutputSendAPIv3SendArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public OutputSendAPIv3SendArray $Sent;
}
