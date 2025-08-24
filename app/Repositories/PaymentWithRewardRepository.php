<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\PaymentWithReward;

class PaymentWithRewardRepository extends Repository
{
    public static function model()
    {
        return PaymentWithReward::class;    
    }
}