<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BAACGroupSub1Show extends Model
{
    protected $connection = 'sqlsrv_bless';
	protected $primaryKey = 'id';
	protected $table = 'BAACGroupProgressSubShow';
}
