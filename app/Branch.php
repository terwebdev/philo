<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\User;

class Branch extends Model
{
    protected $connection = 'sqlsrv_bless';
    protected $table = 'BAACGroupBranches';

    use \App\Traits\ScopeByLevel;

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'BAACUsersBranches',
            'branch_id',
            'user_id'
        );
    }


}
