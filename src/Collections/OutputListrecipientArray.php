<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputListrecipient;
use \TypedArray\TypedCollection;

final class OutputListrecipientArray extends TypedCollection
{
    protected OutputListrecipient $type;
}
