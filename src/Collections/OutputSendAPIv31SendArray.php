<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv31Send;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendArray extends TypedCollection
{
    protected OutputSendAPIv31Send $type;
}
