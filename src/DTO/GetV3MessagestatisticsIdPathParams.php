<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3MessagestatisticsIdPathParams extends DTO
{
    #[Required]
    public int $message_ID;
}
