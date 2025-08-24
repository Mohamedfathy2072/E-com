<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\DeliveryArea;

class DeliveryAreaRepository extends Repository
{
    public static function model()
    {
        return DeliveryArea::class;    
    }
}