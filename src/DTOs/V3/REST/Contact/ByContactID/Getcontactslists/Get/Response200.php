<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contact\ByContactID\Getcontactslists\Get;

use \MailjetSDK\Collections\OutputContactGetcontactslistsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputContactGetcontactslistsArray $Data;

    public int $Total;
}
