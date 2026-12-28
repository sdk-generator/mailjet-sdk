<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContactfilter;
use \TypedArray\TypedCollection;

final class OutputContactfilterArray extends TypedCollection
{
    protected OutputContactfilter $type;
}
