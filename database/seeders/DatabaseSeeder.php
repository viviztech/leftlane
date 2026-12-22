<?php
namespace Database\Seeders;
use App\Models\Story;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach(json_decode(file_get_contents(database_path('episodes.json')),true) as $index=>$episode) {
            $publishedAt = $episode['published_at'];
            unset($episode['published_at']);
            $data=$episode+['section'=>'காணொளி','author'=>'Left Lane Tamil','body'=>'','correction'=>'','image'=>'','credit'=>'','alt'=>'','topic'=>'','source'=>''];
            Story::firstOrCreate(['slug'=>$episode['video']],['working'=>$data,'approved'=>$data,'published_at'=>$publishedAt,'status'=>'published','lead'=>$index===0]);
        }
    }
}
