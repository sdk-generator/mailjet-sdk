<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send\Messages\Item;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\Bcc\Item;
use \TypedArray\TypedCollection;

final class Bcc extends TypedCollection
{
    protected Item $type;
}
