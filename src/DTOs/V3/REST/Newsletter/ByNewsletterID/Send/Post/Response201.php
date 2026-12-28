<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Send\Post;

use \MailjetSDK\Collections\ActionStatusNewsletterSendArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionStatusNewsletterSendArray $Data;

    public int $Total;
}
