<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send\Messages\Item;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\Attachments\Item;
use \TypedArray\TypedCollection;

final class Attachments extends TypedCollection
{
    protected Item $type;
}
