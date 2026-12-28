<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistsignupIdPathParams extends DTO
{
    #[Required]
    public int $signuprequest_ID;
}
