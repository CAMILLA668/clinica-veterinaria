<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class atestado extends Model
{
      use HasFactory;

   protected $fillable = [
        'animal_id',
        'title',
        'issue_date',
        'file_path',
        'notes'

    ];

    protected $cast = [
        'issue_date' => 'date',
    ];

     public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'animal_id');
    }
}
