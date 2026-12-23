<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputCsvimport;
use \TypedArray\TypedCollection;

final class PostV3CsvimportResponse201Data extends TypedCollection
{
    protected OutputCsvimport $type;
}
