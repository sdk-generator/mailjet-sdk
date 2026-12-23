<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\Enums\Purposes;
use \TypedArray\TypedCollection;

final class BaseTemplatePurposes extends TypedCollection
{
    protected Purposes $type;
}
