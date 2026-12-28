<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send\Messages\Item;

use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\InlinedAttachments\Item;
use \TypedArray\TypedCollection;

final class InlinedAttachments extends TypedCollection
{
    protected Item $type;
}
