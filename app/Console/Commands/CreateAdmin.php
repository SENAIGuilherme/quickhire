<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cria um novo administrador';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->ask('Nome do administrador');
        $email = $this->ask('Email do administrador');
        $password = $this->secret('Senha do administrador');

        if (User::where('email', $email)->exists()) {
            $this->error('Já existe um usuário com esse email.');
            return 1;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'type' => 'admin',
            'password' => Hash::make($password),
        ]);

        Admin::create([
            'user_id' => $user->id,
        ]);

        $this->info('Administrador criado com sucesso!');
        $this->line('---');
        $this->line('Use as credenciais abaixo para login na interface web:');
        $this->line('Email: ' . $email);
        $this->line('Senha: (a senha informada no cadastro)');
        $this->line('---');
        return 0;
    }
}

