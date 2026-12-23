<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewMessageSendAPIv3Send\Recipients\Item;
use \TypedArray\TypedCollection;

final class NewMessageSendAPIv3SendRecipients extends TypedCollection
{
    protected Item $type;
}
