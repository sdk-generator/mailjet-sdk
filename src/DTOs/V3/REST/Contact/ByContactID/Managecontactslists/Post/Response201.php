<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contact\ByContactID\Managecontactslists\Post;

use \MailjetSDK\Collections\OutputContactManagecontactslistsArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputContactManagecontactslistsArray $Data;

    public int $Total;
}
