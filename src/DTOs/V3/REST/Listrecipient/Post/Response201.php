<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Listrecipient\Post;

use \MailjetSDK\Collections\OutputListrecipientArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputListrecipientArray $Data;

    public int $Total;
}
