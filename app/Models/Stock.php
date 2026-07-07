<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['symbol', 'name', 'class', 'sector'])]
class Stock extends Model
{
}
