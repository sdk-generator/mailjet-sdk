<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostSendV3Response201Sent;
use \SDKRuntime\Models\DTO;

final class PostSendV3Response201 extends DTO
{
    public PostSendV3Response201Sent $Sent;
}
