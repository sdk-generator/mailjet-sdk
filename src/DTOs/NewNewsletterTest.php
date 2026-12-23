<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\NewNewsletterTestRecipients;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewNewsletterTest extends DTO
{
    #[Required]
    public NewNewsletterTestRecipients $Recipients;
}
