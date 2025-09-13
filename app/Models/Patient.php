<?php
// app/Models/Patient.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cpf',
        'date_of_birth',
        'email',
        'phone',
        'gender',
        'profile_picture_path',
    ];

    /**
     * Relacionamento 1:1 com Address
     */
    public function address()
    {
        return $this->hasOne(Address::class);
    }

    /**
     * Relacionamento 1:1 com ContactInfo
     */
    public function contactInfo()
    {
        return $this->hasOne(ContactInfo::class);
    }

    /**
     * Relacionamento 1:N com PatientHistory
     */
    public function history()
    {
        return $this->hasMany(PatientHistory::class);
    }
}
