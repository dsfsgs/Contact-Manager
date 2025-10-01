<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use CrudTrait;
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'contacts';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    // protected $fillable = [];
    // protected $hidden = [];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */

    public function setImageAttribute($value)
{
    $attribute_name = "image";
    $disk = "public"; // use the 'public' disk
    $destination_path = "uploads"; // folder inside storage/app/public

    // if the image is being removed
    if ($value == null) {
        \Storage::disk($disk)->delete($this->{$attribute_name});
        $this->attributes[$attribute_name] = null;
        return;
    }

    // if a file was uploaded through the form
    if (is_file($value) && $value->isValid()) {
        // delete the old file if it exists
        if (!empty($this->{$attribute_name})) {
            \Storage::disk($disk)->delete($this->{$attribute_name});
        }

        // store the new file and save its path
        $path = $value->store($destination_path, $disk);
        $this->attributes[$attribute_name] = $path;
    }
}

}
