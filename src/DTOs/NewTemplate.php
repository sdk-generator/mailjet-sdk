<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\BaseTemplate\Purposes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewTemplate extends DTO
{
    public string $Author;

    public string $Categories;

    public string $Copyright;

    public string $Description;

    public int $EditMode;

    public bool $IsStarred;

    public bool $IsTextPartGenerationEnabled;

    public string $Locale;

    #[Required]
    public string $Name;

    public string $OwnerType;

    public string $Presets;

    public Purposes $Purposes;
}
