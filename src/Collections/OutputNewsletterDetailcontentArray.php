<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputNewsletterDetailcontent;
use \TypedArray\TypedCollection;

final class OutputNewsletterDetailcontentArray extends TypedCollection
{
    protected OutputNewsletterDetailcontent $type;
}
