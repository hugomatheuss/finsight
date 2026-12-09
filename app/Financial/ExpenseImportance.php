<?php

namespace App\Financial;

enum ExpenseImportance: string
{
    case Essential = 'essential';
    case Flexible = 'flexible';
    case Optional = 'optional';
    case Unclassified = 'unclassified';
}
