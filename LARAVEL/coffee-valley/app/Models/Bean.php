<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bean extends Model
{
    /** @use HasFactory<\Database\Factories\BeanFactory> */
    use HasFactory;

    const CREATED_AT = 'createdDate';
    const UPDATED_AT = 'modifiedDate';

    protected $fillable = [
        'name',
        'price',
        'description',
        'recordStatus',
        'createdBy',
        'modifiedBy',
    ];
}
