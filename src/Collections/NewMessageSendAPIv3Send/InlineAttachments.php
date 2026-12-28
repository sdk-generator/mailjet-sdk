<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewMessageSendAPIv3Send;

use \MailjetSDK\DTOs\NewMessageSendAPIv3Send\InlineAttachments\Item;
use \TypedArray\TypedCollection;

final class InlineAttachments extends TypedCollection
{
    protected Item $type;
}
