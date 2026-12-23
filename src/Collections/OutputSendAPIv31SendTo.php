<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\To\Item;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendTo extends TypedCollection
{
    protected Item $type;
}
