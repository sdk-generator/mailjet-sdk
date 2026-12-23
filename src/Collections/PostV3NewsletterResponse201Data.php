<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputNewsletter;
use \TypedArray\TypedCollection;

final class PostV3NewsletterResponse201Data extends TypedCollection
{
    protected OutputNewsletter $type;
}
