<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostV3ContactIdManagecontactslistsPathParams extends DTO
{
    #[Required]
    public int $contact_ID;

    public string $contact_email;
}
