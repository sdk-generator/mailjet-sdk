<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\Enums\BaseTemplatePurposesItem;
use \TypedArray\TypedCollection;

final class BaseTemplatePurposes extends TypedCollection
{
    protected BaseTemplatePurposesItem $type;
}
