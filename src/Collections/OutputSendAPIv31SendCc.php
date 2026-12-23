<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\Cc\Item;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendCc extends TypedCollection
{
    protected Item $type;
}
