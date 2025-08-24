<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Country;

class CountryRepository extends Repository
{
    public static function model()
    {
        return Country::class;    
    }
}