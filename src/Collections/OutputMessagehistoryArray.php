<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputMessagehistory;
use \TypedArray\TypedCollection;

final class OutputMessagehistoryArray extends TypedCollection
{
    protected OutputMessagehistory $type;
}
