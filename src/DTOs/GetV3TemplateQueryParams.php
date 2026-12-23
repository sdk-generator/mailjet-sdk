<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3TemplateQueryParams extends DTO
{
    public string $Categories;

    public string $CategoriesSelectionMethod;

    public int $EditMode;

    public int $Limit;

    public string $Name;

    public int $Offset;

    public string $OwnerType;

    public string $Purposes;

    public string $PurposesSelectionMethod;

    public string $Sort;

    public bool $countOnly;
}
