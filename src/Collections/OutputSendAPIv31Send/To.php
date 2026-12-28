<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\OutputSendAPIv31Send;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\To\Item;
use \TypedArray\TypedCollection;

final class To extends TypedCollection
{
    protected Item $type;
}
