<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv3Send;
use \TypedArray\TypedCollection;

final class OutputSendAPIv3SendArray extends TypedCollection
{
    protected OutputSendAPIv3Send $type;
}
