<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\Enums\OutputTemplatePurposes as OutputTemplatePurposes2;
use \TypedArray\TypedCollection;

final class OutputTemplatePurposes extends TypedCollection
{
    protected OutputTemplatePurposes2 $type;
}
