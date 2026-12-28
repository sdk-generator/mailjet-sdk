<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\Post;

use \MailjetSDK\Collections\OutputNewsletterArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputNewsletterArray $Data;

    public int $Total;
}
