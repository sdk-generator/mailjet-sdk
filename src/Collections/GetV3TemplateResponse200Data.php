<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputTemplate;
use \TypedArray\TypedCollection;

final class GetV3TemplateResponse200Data extends TypedCollection
{
    protected OutputTemplate $type;
}
