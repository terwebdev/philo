<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Branch;

class User extends Authenticatable
{
    use Notifiable;

    protected $connection = 'sqlsrv_bless';
    protected $table = 'BAACUsersAuth';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];


    public function branches()
    {
        return $this->belongsToMany(
            Branch::class,
            'BAACUsersBranches',
            'user_id',
            'branch_id'
        );
    }


    public function branch()
    {
        // เปลี่ยนจาก return $this->hasMany(...) เป็น belongsTo
        return $this->belongsTo(Branch::class, 'id'); 
    }


}
