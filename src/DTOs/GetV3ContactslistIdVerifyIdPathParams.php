<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistIdVerifyIdPathParams extends DTO
{
    #[Required]
    public int $job_ID;

    #[Required]
    public int $list_ID;
}
