<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tag';
    protected $primaryKey = 'id_tag';
    
    public function buku()
    {
      return $this->belongsToMany
("App\Models\Tag","tag_buku","id_tag","id_buku");
    }
}