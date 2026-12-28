<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\BaseTemplate;

use \MailjetSDK\Enums\BaseTemplatePurposes;
use \TypedArray\TypedCollection;

final class Purposes extends TypedCollection
{
    protected BaseTemplatePurposes $type;
}
