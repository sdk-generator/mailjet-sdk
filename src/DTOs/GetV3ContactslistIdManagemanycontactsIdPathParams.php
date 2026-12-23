<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistIdManagemanycontactsIdPathParams extends DTO
{
    #[Required]
    public int $job_ID;

    #[Required]
    public int $list_ID;

    public string $list_address;
}
