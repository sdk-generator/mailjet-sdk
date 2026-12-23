<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputStatcounters;
use \TypedArray\TypedCollection;

final class GetV3StatcountersResponse200Data extends TypedCollection
{
    protected OutputStatcounters $type;
}
