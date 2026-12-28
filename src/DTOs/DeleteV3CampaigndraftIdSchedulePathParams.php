<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteV3CampaigndraftIdSchedulePathParams extends DTO
{
    #[Required]
    public int $draft_ID;
}
