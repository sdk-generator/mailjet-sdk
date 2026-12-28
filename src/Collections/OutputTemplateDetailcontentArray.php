<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputTemplateDetailcontent;
use \TypedArray\TypedCollection;

final class OutputTemplateDetailcontentArray extends TypedCollection
{
    protected OutputTemplateDetailcontent $type;
}
