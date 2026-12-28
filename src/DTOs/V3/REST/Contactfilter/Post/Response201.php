<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactfilter\Post;

use \MailjetSDK\Collections\OutputContactfilterArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputContactfilterArray $Data;

    public int $Total;
}
