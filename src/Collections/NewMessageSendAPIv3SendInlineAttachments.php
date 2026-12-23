<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewMessageSendAPIv3Send\InlineAttachments\Item;
use \TypedArray\TypedCollection;

final class NewMessageSendAPIv3SendInlineAttachments extends TypedCollection
{
    protected Item $type;
}
