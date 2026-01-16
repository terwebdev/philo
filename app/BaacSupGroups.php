<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BaacSupGroups extends Model
{
    protected $connection = 'sqlsrv_bless';
	protected $primaryKey = 'id';
	protected $table = 'BAACGroupProgressSub';
}
