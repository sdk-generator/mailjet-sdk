<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ListrecipientstatisticsIdPathParams extends DTO
{
    #[Required]
    public int $listrecipient_ID;
}
