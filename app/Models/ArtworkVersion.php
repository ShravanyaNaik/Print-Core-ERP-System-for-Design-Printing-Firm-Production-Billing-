<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtworkVersion extends Model
{
    protected $fillable = ['order_id', 'file_path', 'version_no'];

}
