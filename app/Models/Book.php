<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded=['id'];

    public function reserves()
    {
        return $this->hasMany(Reserve::class);
    }

    public function changeExists()
    {
        $this->update(['status' => 'exists','reserve_id'=> null ]);
    }

    public function changeReserve($reserve_id)
    {
        $this->update(['status' => 'reserved','reserve_id'=>$reserve_id]);
    }

    public function getLastReserveAttribute()
    {
        return Reserve::find($this->reserve_id);
    }
}
