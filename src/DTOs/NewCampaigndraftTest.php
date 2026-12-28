<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\NewCampaigndraftTest\Recipients;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewCampaigndraftTest extends DTO
{
    #[Required]
    public Recipients $Recipients;
}
