<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteV3ContactfilterIdPathParams extends DTO
{
    #[Required]
    public int $contactfilter_ID;

    public string $contactfilter_name;
}
