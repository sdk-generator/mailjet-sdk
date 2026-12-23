<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputApikey;
use \TypedArray\TypedCollection;

final class PostV3ApikeyResponse201Data extends TypedCollection
{
    protected OutputApikey $type;
}
