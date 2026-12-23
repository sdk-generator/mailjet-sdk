<?php
declare(strict_types=1);

namespace MailjetSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class JobIDListIDPath1670d46e extends UriParams
{
    #[Required]
    public int $job_ID;

    #[Required]
    public int $list_ID;
}
