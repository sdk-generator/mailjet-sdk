<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistIdVerifyPathParams extends DTO
{
    #[Required]
    public int $list_ID;
}
