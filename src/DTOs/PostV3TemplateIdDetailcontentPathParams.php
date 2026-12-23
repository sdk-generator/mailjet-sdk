<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PostV3TemplateIdDetailcontentPathParams extends DTO
{
    #[Wire('Owner_Type|Template_Name')]
    public string $Owner_TypeTemplate_Name;

    #[Required]
    public int $template_ID;
}
