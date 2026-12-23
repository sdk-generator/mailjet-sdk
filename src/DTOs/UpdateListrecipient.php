<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateListrecipient extends DTO
{
    public bool $IsUnsubscribed;
}
