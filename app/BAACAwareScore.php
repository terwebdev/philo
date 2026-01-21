<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BAACAwareScore extends Model
{
    protected $connection = 'sqlsrv_bless';
    protected $table = 'BAAC_Awareness_Understanding_Score';
}
