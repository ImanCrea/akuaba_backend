<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Visit extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    protected $fillable = [
        'last_name',
        'first_name',
        'visit_reason',
        'phone_number',
        'identity_number',
        'start_date',
        'end_date',
        'status',
        'visit_type_id',
        'department_id',
        'user_id',
    ];

    protected $guarded = [];

    public function employees() {
        return $this->belongsToMany(Employee::class);
    }

    public function department() {
        return $this->belongsTo(Department::class);
    }

    public function visitType()
    {
        return $this->belongsTo(VisitType::class);
    }
    public function user() {
        return $this->belongsTo(User::class);
    }
}
