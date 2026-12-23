<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistsignupIdPathParams extends DTO
{
    #[Required]
    public int $signuprequest_ID;
}
