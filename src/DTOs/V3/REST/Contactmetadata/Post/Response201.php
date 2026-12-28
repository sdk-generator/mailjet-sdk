<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactmetadata\Post;

use \MailjetSDK\Collections\OutputContactmetadataArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputContactmetadataArray $Data;

    public int $Total;
}
