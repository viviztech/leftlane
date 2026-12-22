<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('newsroom:user {email} {role=contributor}',function(){
    $email=$this->argument('email'); $role=$this->argument('role');
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($role,['editor','contributor'],true)) return 1;
    $password=$this->secret('Choose a password (12 characters minimum)');
    if(strlen($password)<12) return 1;
    $user=new \App\Models\User;
    $user->name=$email; $user->email=$email; $user->role=$role; $user->password=$password; $user->save();
    $this->info('Newsroom account created.');
});
