<?php

namespace App\Models;

//use Illuminate\Database\Model;;
use MongoDB\Laravel\Eloquent\Model;

class scores extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'scores';
    
    protected $fillable = [
        'nama',
        'tugas',
        'uts',
        'uas'
    ];
}