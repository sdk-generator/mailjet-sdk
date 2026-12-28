<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputDns;
use \TypedArray\TypedCollection;

final class OutputDnsArray extends TypedCollection
{
    protected OutputDns $type;
}
