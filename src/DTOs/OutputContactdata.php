<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\ArrayContactdataDataArray;
use \SDKRuntime\Models\DTO;

final class OutputContactdata extends DTO
{
    public ArrayContactdataDataArray $Data;

    public int $ContactID;

    public int $ID;
}
