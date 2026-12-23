<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteV3ParserouteIdPathParams extends DTO
{
    #[Required]
    public int $parseroute_ID;
}
