<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produto;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        
        
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => "test pass"
        ]);
        
        
        for($i = 0; $i < 10000; $i++)
        Produto::create([
            'nome' => 'Bolo de Chocolate ' . $i, 
            'categoria' => 'Bolos', 
            'detalhes' => 'Bolo de Chocolate barrado', 
            'preco' => 8000, 
            'user_id' => 1, 
            'like_count' => 0, 
            'pic_name' => ''
        ]);
    }
}
