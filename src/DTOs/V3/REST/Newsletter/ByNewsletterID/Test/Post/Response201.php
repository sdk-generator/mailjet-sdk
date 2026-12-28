<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Test\Post;

use \MailjetSDK\Collections\ActionStatusNewsletterTestArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionStatusNewsletterTestArray $Data;

    public int $Total;
}
