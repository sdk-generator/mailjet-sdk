<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputTemplate;
use \TypedArray\TypedCollection;

final class PostV3TemplateResponse201Data extends TypedCollection
{
    protected OutputTemplate $type;
}
