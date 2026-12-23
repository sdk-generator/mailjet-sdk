<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3MessagestatisticsIdPathParams extends DTO
{
    #[Required]
    public int $message_ID;
}
