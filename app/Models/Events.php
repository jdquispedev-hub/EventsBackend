<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

            // $table->id();
            // $table->string('title');
            // $table->text('description');
            // $table->dateTime('datetime');
            // $table->string('location');
            // $table->decimal('price', 10, 2);
            // $table->string('image_url');
            // $table->string('category');
            // $table->integer('priority');
            // $table->timestamps();


class Events extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'title',
        'description',
        'datetime',
        'location',
        'price',
        'image_url',
        'category',
        'priority',
    ];

}
