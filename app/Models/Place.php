<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Place extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'description', 'address', 'location'];
    
    // Accessor untuk mengambil koordinat dalam format yang mudah digunakan
    public function getLocationAttribute($value)
    {
        if (!$value) return null;
        
        // Parse WKB (Well-Known Binary) ke format array
        $coordinates = unpack('x/x/x/x/corder/Ltype/dlat/dlon', $value);
        
        return [
            'lat' => $coordinates['lat'],
            'lng' => $coordinates['lon']
        ];
    }
    
    // Mutator untuk menyimpan koordinat
    public function setLocationAttribute($value)
    {
        if (is_array($value) && isset($value['lat']) && isset($value['lng'])) {
            // Konversi ke format POINT MySQL
            $this->attributes['location'] = \DB::raw(
                "POINT({$value['lng']}, {$value['lat']})"
            );
        }
    }
}