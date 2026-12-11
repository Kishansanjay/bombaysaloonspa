<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Bavix\Wallet\Traits\HasWallet;
use Bavix\Wallet\Interfaces\Wallet;

class UserLogin extends Model implements Wallet
{
    use HasWallet;
    protected $table = 'app_users';
}
