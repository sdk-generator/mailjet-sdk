<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\Bcc\Item;
use \TypedArray\TypedCollection;

final class NewSendAPIv31SendMessagesItemBcc extends TypedCollection
{
    protected Item $type;
}
