<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Template;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $Categories;

    public string $CategoriesSelectionMethod;

    public int $EditMode;

    public string $Name;

    public string $OwnerType;

    public string $Purposes;

    public string $PurposesSelectionMethod;
}
