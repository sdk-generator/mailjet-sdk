<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class DeleteV3ContactmetadataIdPathParams extends DTO
{
    #[Wire('NameSpace|contactmetadata_name')]
    public string $NameSpaceContactmetadata_name;

    #[Required]
    public int $contactmetadata_ID;
}
