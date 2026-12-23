<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\NewMessageSendAPIv3SendAttachmentsItem;
use \TypedArray\TypedCollection;

final class NewMessageSendAPIv3SendAttachments extends TypedCollection
{
    protected NewMessageSendAPIv3SendAttachmentsItem $type;
}
