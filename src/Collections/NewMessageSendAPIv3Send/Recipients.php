<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewMessageSendAPIv3Send;

use \MailjetSDK\DTOs\NewMessageSendAPIv3Send\Recipients\Item;
use \TypedArray\TypedCollection;

final class Recipients extends TypedCollection
{
    protected Item $type;
}
