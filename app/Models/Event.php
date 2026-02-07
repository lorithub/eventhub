<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model {
    use HasFactory;

    protected $fillable = ['titre', 'description', 'date', 'lieu', 'cover_path', 'user_id'];

    protected $casts = ['date' => 'datetime'];

    public function organizer() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories() {
        return $this->belongsToMany(Category::class, 'category_event');
    }

    public function participants() {
        return $this->belongsToMany(User::class, 'event_user');
    }
}