<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contact\Managemanycontacts\Post;

use \MailjetSDK\Collections\ActionIDContactManagemanycontactsArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionIDContactManagemanycontactsArray $Data;

    public int $Total;
}
