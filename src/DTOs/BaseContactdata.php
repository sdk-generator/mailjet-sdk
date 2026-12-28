<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\ArrayContactdataDataArray;
use \SDKRuntime\Models\DTO;

final class BaseContactdata extends DTO
{
    public ArrayContactdataDataArray $Data;
}
