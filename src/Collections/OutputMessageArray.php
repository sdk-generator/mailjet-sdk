<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputMessage;
use \TypedArray\TypedCollection;

final class OutputMessageArray extends TypedCollection
{
    protected OutputMessage $type;
}
