<?php

namespace App\Models;

use Illuminate\Support\Arr;

class Post
{
    public static function all()
    {
        return [
            [
                'id' => 1,
                'slug' => 'judul-artikel-1',
                'title' => 'Judul Artikel 1',
                'author' => 'Riduan',
                'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.
                           Quam harum ea ex magni eligendi cumque. Recusandae commodi
                           suscipit reiciendis libero eum distinctio, nulla eligendi
                           provident atque impedit delectus.'
            ],

            [
                'id' => 2,
                'slug' => 'judul-artikel-2',
                'title' => 'Judul Artikel 2',
                'author' => 'Riduan',
                'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                           Repudiandae accusamus dolores nemo, veniam blanditiis eius
                           autem eligendi quasi neque dolorem necessitatibus, cumque labore eaque.
                           Aperiam nam similique perspiciatis doloremque atque! lalala'
            ]
        ];
    }
}