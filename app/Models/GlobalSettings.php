<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalSettings extends Model
{
    protected $fillable = [
                            'gen_comm_level', 
                            'min_deposit',
                            'min_activation',
                            'min_withdrawal',
                            'max_deposit',
                            'max_activation',
                            'max_withdrawal',
                            'dep_comm_level',
                            'ref_comm',
                            'deposit_rate',
                            'withdraw_rate',
                            'ivr_com',
                            'inv_charge_level',

                            'min_p2p',
                            'max_p2p',
                            'min_transfer',
                            'max_transfer',
                            'min_withdrawal_bdt',
                            'max_withdrawal_bdt',
                            'min_withdrawal_bank_bdt',
                            'max_withdrawal_bank_bdt',
                            'withdraw_rate_banking',
                            'ussd_withdraw_charge',
                            'bdt_withdraw_charge',
                        ];
 
     

}
