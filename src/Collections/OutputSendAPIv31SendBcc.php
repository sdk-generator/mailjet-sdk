<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\Bcc\Item;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendBcc extends TypedCollection
{
    protected Item $type;
}
