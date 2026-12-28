<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item;
use \TypedArray\TypedCollection;

final class Messages extends TypedCollection
{
    protected Item $type;
}
