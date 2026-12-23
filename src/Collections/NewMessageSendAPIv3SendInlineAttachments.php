<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\NewMessageSendAPIv3SendInlineAttachmentsItem;
use \TypedArray\TypedCollection;

final class NewMessageSendAPIv3SendInlineAttachments extends TypedCollection
{
    protected NewMessageSendAPIv3SendInlineAttachmentsItem $type;
}
