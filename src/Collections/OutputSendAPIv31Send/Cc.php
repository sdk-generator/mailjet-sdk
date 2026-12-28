<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\OutputSendAPIv31Send;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\Cc\Item;
use \TypedArray\TypedCollection;

final class Cc extends TypedCollection
{
    protected Item $type;
}
