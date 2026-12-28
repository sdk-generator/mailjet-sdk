<?php
declare(strict_types=1);

namespace MailjetSDK\Path\V3\REST\Contactslist\ByListID\Managemanycontacts;

use \SDKRuntime\Request\UriParams;

final class ByJobID extends UriParams
{
    public int $job_ID;

    public int $list_ID;
}
