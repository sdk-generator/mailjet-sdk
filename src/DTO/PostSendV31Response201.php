<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostSendV31Response201Messages;
use \SDKRuntime\Models\DTO;

final class PostSendV31Response201 extends DTO
{
    public PostSendV31Response201Messages $Messages;
}
