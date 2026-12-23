<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\NewSendAPIv31SendMessagesItemToItem;
use \TypedArray\TypedCollection;

final class NewSendAPIv31SendMessagesItemTo extends TypedCollection
{
    protected NewSendAPIv31SendMessagesItemToItem $type;
}
