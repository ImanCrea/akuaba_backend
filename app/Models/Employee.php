<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Employee extends Model {
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'photo',
        'first_name',
        'last_name',
        'phone_number',
        'email',
        'position_id',
        'gender',
        'birth_date',
        'hire_date',
        'user_id'
    ];

    protected $guarded = [];

    public function position() {
        return $this->belongsTo(Position::class);
    }

    public function visits() {
        return $this->belongsToMany(Visit::class);
    }
}
