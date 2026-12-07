<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
    'name',
    'person_name',
    'phone',
    'email',
    'address'
];
 public function purchases()
{
    return $this->hasMany(Purchase::class);
}

}
