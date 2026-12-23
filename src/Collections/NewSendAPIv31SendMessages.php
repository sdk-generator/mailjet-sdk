<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\NewSendAPIv31SendMessagesItem;
use \TypedArray\TypedCollection;

final class NewSendAPIv31SendMessages extends TypedCollection
{
    protected NewSendAPIv31SendMessagesItem $type;
}
