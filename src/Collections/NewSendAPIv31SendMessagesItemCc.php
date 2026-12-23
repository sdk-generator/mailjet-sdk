<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\Cc\Item;
use \TypedArray\TypedCollection;

final class NewSendAPIv31SendMessagesItemCc extends TypedCollection
{
    protected Item $type;
}
