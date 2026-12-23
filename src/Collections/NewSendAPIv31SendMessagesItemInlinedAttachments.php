<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\InlinedAttachments\Item;
use \TypedArray\TypedCollection;

final class NewSendAPIv31SendMessagesItemInlinedAttachments extends TypedCollection
{
    protected Item $type;
}
