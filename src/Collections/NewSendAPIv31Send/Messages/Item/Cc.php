<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send\Messages\Item;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\Cc\Item;
use \TypedArray\TypedCollection;

final class Cc extends TypedCollection
{
    protected Item $type;
}
