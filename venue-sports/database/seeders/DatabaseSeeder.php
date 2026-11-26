<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name'=>'Admin','email'=>'admin@mail.com','password'=>Hash::make('password'),'role'=>'admin']);
        User::create(['name'=>'Staff','email'=>'staff@mail.com','password'=>Hash::make('password'),'role'=>'staff']);
        User::create(['name'=>'Patrick Jane','email'=>'jane@gmail.com','password'=>Hash::make('password'),'role'=>'member','phone'=>'08123456789','level'=>'Gold']);
        User::create(['name'=>'Erwin Smith','email'=>'erwin@gmail.com','password'=>Hash::make('password'),'role'=>'member','phone'=>'08561234123','level'=>'Basic']);
        User::create(['name'=>'Edward Norton','email'=>'edward@gmail.com','password'=>Hash::make('password'),'role'=>'member','phone'=>'08959876543','level'=>'VIP']);
    }
}