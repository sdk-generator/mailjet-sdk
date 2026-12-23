<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\NewMessageSendAPIv3SendRecipientsItem;
use \TypedArray\TypedCollection;

final class NewMessageSendAPIv3SendRecipients extends TypedCollection
{
    protected NewMessageSendAPIv3SendRecipientsItem $type;
}
