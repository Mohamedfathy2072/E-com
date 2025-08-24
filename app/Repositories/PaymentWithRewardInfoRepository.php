<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\PaymentWithRewardInfo;

class PaymentWithRewardInfoRepository extends Repository
{
    public static function model()
    {
        return PaymentWithRewardInfo::class;    
    }
}