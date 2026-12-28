<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Verify\ByJobID\Get;

use \MailjetSDK\Collections\OutputContactslistVerifyDataArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputContactslistVerifyDataArray $Data;

    public int $Total;
}
