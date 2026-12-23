<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \MailjetSDK\Collections\OutputTemplatePurposes;
use \SDKRuntime\Models\DTO;

final class OutputTemplate extends DTO
{
    public string $Author;

    public string $Categories;

    public string $Copyright;

    public string $Description;

    public int $EditMode;

    public bool $IsStarred;

    public bool $IsTextPartGenerationEnabled;

    public string $Locale;

    public string $Name;

    public string $OwnerType;

    public string $Presets;

    public OutputTemplatePurposes $Purposes;

    public string $CreatedAt;

    public int $ID;

    public string $LastUpdatedAt;

    public int $OwnerId;

    public stdClass $Previews;
}
