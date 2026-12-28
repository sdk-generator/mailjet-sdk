<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputTemplate;
use \TypedArray\TypedCollection;

final class OutputTemplateArray extends TypedCollection
{
    protected OutputTemplate $type;
}
