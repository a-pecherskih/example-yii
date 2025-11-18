<?php

namespace app\apps\Domain\ValueObject;

enum MenuType
{
    case Brand;
    case Category;
    case Group;
    case Separator;
    case PropertyList;
    case PropertyListItem;
    case BrandItem;
    case Link;
    case CatalogFilter;
}