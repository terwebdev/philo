<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BAACEngagementScore extends Model
{
    protected $connection = 'sqlsrv_bless';
    protected $table = 'BAACEngagementScore';
}
