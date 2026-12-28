<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\OutputSendAPIv31Send;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\Bcc\Item;
use \TypedArray\TypedCollection;

final class Bcc extends TypedCollection
{
    protected Item $type;
}
