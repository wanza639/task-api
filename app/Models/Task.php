<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'due_date',
        'priority',
        'status',
    ];

    const STATUS_TRANSITIONS = [
        'pending' => 'in_progress',
        'in_progress' => 'done',
    ];

    public function canTransitionTo($newStatus)
    {
        return self::STATUS_TRANSITIONS[$this->status] === $newStatus ?? false;
    }

    public function nextStatus()
    {
        return self::STATUS_TRANSITIONS[$this->status] ?? null;
    }
}