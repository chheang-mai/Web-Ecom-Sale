<?php 
    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class News extends Model{
        protected $fillable=[
            'title',
            'banner',
            'thumbnail',
            'description',
            'thumbnail',
            'views'
        ];
        protected $table = 'news';
    }





?>