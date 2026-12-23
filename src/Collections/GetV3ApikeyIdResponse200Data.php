<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputApikey;
use \TypedArray\TypedCollection;

final class GetV3ApikeyIdResponse200Data extends TypedCollection
{
    protected OutputApikey $type;
}
