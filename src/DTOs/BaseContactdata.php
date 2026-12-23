<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\BaseContactdataData;
use \SDKRuntime\Models\DTO;

final class BaseContactdata extends DTO
{
    public BaseContactdataData $Data;
}
