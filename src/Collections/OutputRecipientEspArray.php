<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputRecipientEsp;
use \TypedArray\TypedCollection;

final class OutputRecipientEspArray extends TypedCollection
{
    protected OutputRecipientEsp $type;
}
