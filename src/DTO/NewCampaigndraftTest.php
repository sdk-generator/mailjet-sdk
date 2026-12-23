<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\NewCampaigndraftTestRecipients;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewCampaigndraftTest extends DTO
{
    #[Required]
    public NewCampaigndraftTestRecipients $Recipients;
}
