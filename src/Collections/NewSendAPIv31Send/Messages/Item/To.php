<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send\Messages\Item;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\To\Item;
use \TypedArray\TypedCollection;

final class To extends TypedCollection
{
    protected Item $type;
}
