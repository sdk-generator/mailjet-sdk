<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewMessageSendAPIv3Send\Attachments\Item;
use \TypedArray\TypedCollection;

final class NewMessageSendAPIv3SendAttachments extends TypedCollection
{
    protected Item $type;
}
