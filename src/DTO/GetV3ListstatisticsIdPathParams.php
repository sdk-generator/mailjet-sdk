<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ListstatisticsIdPathParams extends DTO
{
    #[Required]
    public int $list_ID;
}
