<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\NewSendAPIv31SendMessagesItemCcItem;
use \TypedArray\TypedCollection;

final class NewSendAPIv31SendMessagesItemCc extends TypedCollection
{
    protected NewSendAPIv31SendMessagesItemCcItem $type;
}
