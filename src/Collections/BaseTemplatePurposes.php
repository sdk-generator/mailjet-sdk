<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\Enums\BaseTemplatePurposes as BaseTemplatePurposes2;
use \TypedArray\TypedCollection;

final class BaseTemplatePurposes extends TypedCollection
{
    protected BaseTemplatePurposes2 $type;
}
