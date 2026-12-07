<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'rooms';

    public function status(){
        return $this->belongsTo(RoomStatus::class,'status_id','id');
    }
    public function type(){
        return $this->belongsTo(Type::class, 'type_id', 'id');
    }
    public function images(){
        return $this->hasMany(ImageRoom::class);
    }

    // First uploaded photo, otherwise one of the stock room photos.
    public function getPhotoUrlAttribute(){
        $image = $this->images->first();

        return $image
            ? asset('storage/' . $image->image)
            : asset('img/opt/room-' . (($this->id - 1) % 20 + 1) . '.jpg');
    }

    public function getLayoutListAttribute(){
        if ($this->capacity <= 5) {
            return ['2 ruangan', '1 kamar mandi', '1 balkon', '2 sofa'];
        }
        if ($this->capacity <= 10) {
            return ['3 ruangan', '2 kamar mandi', '2 balkon', '4 sofa'];
        }

        return ['4 ruangan', '2 kamar mandi', '2 balkon', '6 sofa'];
    }

    public function getAmenityListAttribute(){
        $amenities = ['Wifi', 'Televisi', 'AC'];
        if ($this->capacity > 5) {
            $amenities[] = 'Pemanas ruangan';
        }
        if ($this->capacity > 10) {
            $amenities[] = 'Ruang merokok';
        }

        return $amenities;
    }
}
