<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContactslistImportList;
use \TypedArray\TypedCollection;

final class OutputContactslistImportListArray extends TypedCollection
{
    protected OutputContactslistImportList $type;
}
