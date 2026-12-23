<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\Enums\NewTemplatePurposes as NewTemplatePurposes2;
use \TypedArray\TypedCollection;

final class NewTemplatePurposes extends TypedCollection
{
    protected NewTemplatePurposes2 $type;
}
