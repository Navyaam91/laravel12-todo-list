<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'complete',
        'completed_at',
    ];

    protected $casts = [
        'complete' => 'boolean',
        'completed_at' => 'datetime',
    ];

    // -------- CRUD Methods -------- //

    // Create new task
    public static function storeTask($data)
    {
        return self::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'complete' => false,
            'completed_at' => null,
        ]);
    }

    // Update existing task
    public function updateTask($data)
    {
        $this->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'complete' => $data['complete'] ?? false,
            'completed_at' => !empty($data['complete']) ? now() : null,
        ]);

        return $this;
    }

    // Delete task
    public function deleteTask()
    {
        return $this->delete();
    }
}
