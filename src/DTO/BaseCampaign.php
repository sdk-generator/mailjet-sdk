<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BaseCampaign extends DTO
{
    public bool $IsDeleted;

    public bool $IsStarred;
}
