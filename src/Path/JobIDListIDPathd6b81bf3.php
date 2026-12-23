<?php
declare(strict_types=1);

namespace MailjetSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class JobIDListIDPathd6b81bf3 extends UriParams
{
    #[Required]
    public int $job_ID;

    #[Required]
    public int $list_ID;
}
