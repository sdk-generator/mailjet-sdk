<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\OutputSendAPIv31Send;

use \MailjetSDK\DTOs\OutputSendAPIv31Send\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
