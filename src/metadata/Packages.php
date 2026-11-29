<?php

declare(strict_types=1);


namespace pvc\err\metadata;

enum Packages: int
{
    case PVC_ERR = 10;
    case PVC_FRMTR = 11;
    case PVC_STRUCT_COLLECTION = 12;
    case PVC_STRUCT_TREE = 13;
    case PVC_STRUCT_TREE_SEARCH = 14;
    case PVC_PARSER = 15;
}