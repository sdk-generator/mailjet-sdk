<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputNewsletterSchedule;
use \TypedArray\TypedCollection;

final class GetV3NewsletterIdScheduleResponse200Data extends TypedCollection
{
    protected OutputNewsletterSchedule $type;
}
