<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $table = 'type_rooms';

    protected $fillable = [
        'name', 'foto', 'foto2', 'foto3', 'foto4', 'foto5',
        'price', 'facilities', 'information', 'capacity', 'bed'
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class, 'type_id', 'id');
    }

    public function getFacilityNamesAttribute()
    {
        if (!$this->facilities) return [];

        $ids = explode(',', $this->facilities);
        return \App\Models\RoomFacility::whereIn('id', $ids)
                                       ->pluck('facility_name')
                                       ->toArray();
    }

    public function availableRoomsCount()
    {
        return $this->rooms()->where('status', 'available')->count();
    }

    public function availableRooms()
    {
        return $this->rooms()->where('status', 'available')->get();
    }
}