<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\Errors\Item;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendErrors extends TypedCollection
{
    protected Item $type;
}
