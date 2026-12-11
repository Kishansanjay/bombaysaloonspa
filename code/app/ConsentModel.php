<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ConsentModel extends Model
{
    protected $table = 'concern_form';
    protected $primaryKey = 'consern_form_id';

    /**
     * Get the user associated with the ConsentModel
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user(): HasOne
    {
        return $this->hasOne(UserLogin::class, 'id', 'u_id');
    }
    
    /**
     * getCreatedAt
     *
     * @param  mixed $value
     * @return string
     */
    function getCreatedAtAttribute($value){
        return Carbon::parse($value)->format('d-m-Y');
    }
}
