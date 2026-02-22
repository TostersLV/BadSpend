<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendEmail;


class Spendings extends Model
{
    protected $fillable = ['user_id', 'category_id', 'name', 'spent', 'image', 'reason' ];

    public function category(): BelongsTo

    {

        return $this->belongsTo(Category::class);

    }
    public function user(): BelongsTo

    {

        return $this->belongsTo(User::class);

    }
    protected static function booted():void 
    {

        static::updated(function ($spending) {
        
        if ($spending->wasChanged('spent')) {      
            
            $currentTotal = Spendings::where('category_id', $spending->category_id)->sum('spent');

            $previousTotal = $currentTotal - $spending->spent + $spending->getOriginal('spent');

           
            if ($previousTotal < 100 && $currentTotal >= 100) {
                Mail::to($spending->user)->send(new SendEmail($spending));
            }
        }
    });
    }
    
}
