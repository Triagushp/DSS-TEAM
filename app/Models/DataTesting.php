<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataTesting extends Model
{
    use HasFactory;

    protected $table = 'data_testing';

    protected $fillable = [
        'komentar',
        'label',
        'prediksi_svm',
        'prediksi_nbc'
    ];

    protected $casts = [
        'label' => 'string',
        'prediksi_svm' => 'string',
        'prediksi_nbc' => 'string',
    ];

    public $timestamps = true;
}
