<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistIdManagecontactPathParams extends DTO
{
    #[Required]
    public int $list_ID;

    public string $list_address;
}
