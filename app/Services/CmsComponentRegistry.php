<?php

namespace App\Services;

class CmsComponentRegistry
{
    public static function getCommonFields(): array
    {
        return [
            ["name" => "textColor", "label" => "Kolor tekstu", "type" => "color"],
            ["name" => "backgroundImage", "label" => "Zdjęcie tła", "type" => "image"],
            ["name" => "paddingTop", "label" => "Padding Góra", "type" => "text"],
            ["name" => "paddingBottom", "label" => "Padding Dół", "type" => "text"],
            ["name" => "paddingLeft", "label" => "Padding Lewo", "type" => "text"],
            ["name" => "paddingRight", "label" => "Padding Prawo", "type" => "text"],
            ["name" => "marginTop", "label" => "Margines Góra", "type" => "text"],
            ["name" => "marginBottom", "label" => "Margines Dół", "type" => "text"],
        ];
    }
}
