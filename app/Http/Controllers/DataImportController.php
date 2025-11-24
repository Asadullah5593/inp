<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataImportController extends Controller
{
    protected function test()
    {
        $users = DB::connection('mysql2')->table('wp_posts')
                        // ->join('wp_term_relationships', 'wp_posts.ID', '=', 'wp_term_relationships.object_id')
                        // ->limit(100)
                        // ->orderBy('wp_term_relationships.term_taxonomy_id', 'desc')
                        // ->groupBy('wp_term_relationships.object_id')
                        ->limit(100)
                        ->where('wp_posts.post_type' , 'post')
                        // ->where('wp_posts.ID' , 68522)
                        ->get();

        foreach($users as $key){
            echo "<br>";
            echo "<h3> KEY </h3>";
            print_r($key);
            echo "<br>";
            echo "*****************************************************";

                    $data = DB::connection('mysql2')->table('wp_term_relationships')
                        // ->join('wp_term_relationships', 'wp_posts.ID', '=', 'wp_term_relationships.object_id')
                        ->join('wp_term_taxonomy', 'wp_term_relationships.term_taxonomy_id', '=', 'wp_term_taxonomy.term_id')
                        ->join('wp_terms', 'wp_term_taxonomy.term_taxonomy_id', '=', 'wp_terms.term_id')
                        // ->limit(100)
                        // ->orderBy('wp_term_relationships.term_taxonomy_id', 'desc')
                        // ->limit(100)
                        ->where('wp_term_relationships.object_id' , $key->ID)
                        // ->where('wp_posts.post_type' , 'post')
                        ->get();
            // echo "<pre>";
            echo "<pre>";
            print_r($data);
            echo "<br>";
            echo "*****************************************************";
            // $users = DB::connection('mysql2')->table('wp_posts')
            //             ->join('wp_term_relationships', 'wp_posts.ID', '=', 'wp_term_relationships.object_id')
            //             // ->limit(100)
            //             ->orderBy('wp_term_relationships.term_taxonomy_id', 'desc')
            //             ->groupBy('wp_term_relationships.object_id')
            //             ->where('wp_posts.post_type' , 'post')
            //             ->get();
        }   
        // dd($users);
// $users = DB::table('users')
//                      ->select(DB::raw('count(*) as user_count, status'))
//                      ->where('status', '<>', 1)
//                      ->groupBy('status')
//                      ->get();
    }
}
